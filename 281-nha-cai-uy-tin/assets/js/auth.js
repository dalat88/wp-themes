(function () {
    const host = document.querySelector('[data-nct-auth-host]');
    const sent = new Map();
    const validMail = /^[^\s@|]+@[^\s@|]+\.[^\s@|]+$/;

    function setup(root, popup) {
        const text = JSON.parse(root.querySelector('[data-nct-auth-text]').textContent);
        const find = (selector) => root.querySelector(selector);
        const codeForm = find('[data-nct-auth-code]');
        const note = find('[data-nct-auth-note]');
        const resend = find('[data-nct-auth-resend]');
        let job = null;
        let timer = 0;
        let busy = false;

        const post = (path, data) =>
            fetch(root.dataset.api + path, { method: 'POST', body: JSON.stringify(data) })
                .then((res) => res.json())
                .catch(() => ({ error: 'net' }));

        const say = (message, bad) => {
            note.textContent = message || '';
            note.classList.toggle('nct-access-bad', !!bad);
        };

        const warn = (form, messages) => {
            const box = form.closest('[data-nct-auth-view]').querySelector('[data-nct-auth-alerts]');
            box.replaceChildren(
                ...messages.map((message) => {
                    const p = document.createElement('p');
                    p.className = 'nct-access-alert';
                    p.setAttribute('role', 'alert');
                    p.textContent = message;
                    return p;
                })
            );
            if (messages.length) {
                box.scrollIntoView({ block: 'nearest' });
            }
        };

        const show = (view) => {
            root.querySelectorAll('[data-nct-auth-view]').forEach((panel) => {
                panel.hidden = panel.getAttribute('data-nct-auth-view') !== view;
            });
            root.dataset.view = view;
            const link = find('[data-nct-auth-go="' + view + '"]');
            if (!popup && link) {
                history.replaceState(null, '', link.pathname + location.search);
            }
            const first = find('[data-nct-auth-view="' + view + '"] input:not([type="hidden"])');
            if (first) {
                first.focus({ preventScroll: true });
            }
        };

        const countdown = () => {
            clearInterval(timer);
            const tick = () => {
                const left = Math.ceil(((sent.get(job.key)?.at || 0) + 60000 - Date.now()) / 1000);
                resend.disabled = left > 0;
                resend.textContent = text.resend + (left > 0 ? ' (' + left + 's)' : '');
                if (left <= 0) {
                    clearInterval(timer);
                }
            };
            tick();
            timer = setInterval(tick, 1000);
        };

        const send = async (again) => {
            const now = job;
            const old = sent.get(now.key);
            if (!again && old?.token && old.until - Date.now() > 60000) {
                say(text.delivered);
                countdown();
                return;
            }
            resend.disabled = true;
            say(text.sending);
            const res = await post('/send', { email: now.email, purpose: now.purpose });
            if (res.token) {
                sent.set(now.key, {
                    token: res.token,
                    until: Number(res.token.split('.')[0]) * 1000,
                    at: Date.now(),
                });
            } else if (res.error === 'wait') {
                sent.set(now.key, { ...old, at: Date.now() });
            }
            if (job === now) {
                say(res.token ? text.delivered : text[res.error] || text.server, !res.token);
                countdown();
            }
        };

        const verify = async () => {
            const code = codeForm.elements.otp.value;
            const token = sent.get(job.key)?.token;
            if (busy) {
                return;
            }
            if (code.length !== 6 || !token) {
                say(code.length !== 6 ? text.short : text.wait, true);
                return;
            }
            busy = true;
            say(text.checking);
            const now = job;
            const res = await post('/verify', { email: now.email, code, token });
            busy = false;
            if (job !== now) {
                return;
            }
            if (res.ok && res.proof) {
                sent.delete(now.key);
                now.form.elements.otp_proof.value = res.proof;
                now.form.submit();
                return;
            }
            const error = { wait: text.many, net: text.net }[res.error] || text.wrong;
            say(error, true);
            codeForm.elements.otp.select();
        };

        const start = async (form) => {
            const email = form.querySelector('[data-nct-auth-email]').value.trim().toLowerCase();
            const purpose = form.getAttribute('data-nct-auth-otp');
            if (!validMail.test(email)) {
                warn(form, [text.email]);
                return;
            }
            const [owner, , kind, until] = form.elements.otp_proof.value.split('|');
            if (owner === email && kind === purpose && Number(until) * 1000 - Date.now() > 30000) {
                form.submit();
                return;
            }
            if (purpose === 'register') {
                const body = new FormData(form);
                body.append('nct_auth_precheck', '1');
                const button = form.querySelector('[type="submit"]');
                button.disabled = true;
                const res = await fetch(form.action, { method: 'POST', body, credentials: 'same-origin' })
                    .then((r) => r.json())
                    .catch(() => ({ errors: [text.net] }));
                button.disabled = false;
                warn(form, res.errors || []);
                if (res.errors?.length) {
                    return;
                }
            }
            job = { form, email, purpose, key: purpose + ':' + email };
            find('[data-nct-auth-to]').textContent = email;
            codeForm.reset();
            job.from = form.closest('[data-nct-auth-view]').getAttribute('data-nct-auth-view');
            show('otp');
            send(false);
        };

        root.addEventListener('submit', (event) => {
            if (event.target === codeForm) {
                event.preventDefault();
                verify();
            } else if (event.target.getAttribute('data-nct-auth-otp')) {
                event.preventDefault();
                start(event.target);
            }
        });

        root.addEventListener('input', (event) => {
            if (event.target.name === 'otp') {
                event.target.value = event.target.value.replace(/\D/g, '').slice(0, 6);
                if (event.target.value.length === 6) {
                    verify();
                }
            }
        });

        root.addEventListener('click', (event) => {
            const eye = event.target.closest('[data-nct-auth-eye]');
            const go = event.target.closest('[data-nct-auth-go]');
            if (eye) {
                const input = eye.parentElement.querySelector('input');
                const open = input.type === 'password';
                input.type = open ? 'text' : 'password';
                eye.textContent = open ? text.hide : text.show;
                eye.setAttribute('aria-pressed', String(open));
            } else if (go && !event.metaKey && !event.ctrlKey && !event.shiftKey) {
                event.preventDefault();
                show(go.getAttribute('data-nct-auth-go'));
            } else if (event.target.closest('[data-nct-auth-back]')) {
                show(job.from);
                job = null;
                clearInterval(timer);
            } else if (event.target.closest('[data-nct-auth-resend]')) {
                send(true);
            } else if (event.target.closest('[data-nct-auth-close]')) {
                event.preventDefault();
                close(root);
            }
        });

        return show;
    }

    function close(root) {
        root.remove();
        document.documentElement.classList.remove('nct-access-open');
    }

    const page = document.querySelector('[data-nct-auth]');
    if (page) {
        setup(page, false);
        return;
    }
    if (!host) {
        return;
    }
    if (document.cookie.includes('nct_auth_in=')) {
        document.cookie = 'nct_auth_in=; path=/; max-age=0';
        location.reload();
        return;
    }

    let styled = null;
    let loading = false;
    const paint = () =>
        (styled ??= new Promise((done) => {
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = host.dataset.css;
            link.onload = link.onerror = done;
            document.head.appendChild(link);
        }));

    async function open(link) {
        const url = new URL(link.href);
        url.searchParams.set('khung', '1');
        if (!url.searchParams.has('redirect_to')) {
            url.searchParams.set('redirect_to', location.href);
        }
        const [res] = await Promise.all([fetch(url, { credentials: 'same-origin', cache: 'no-store' }), paint()]);
        if (res.status === 204) {
            location.reload();
            return;
        }
        if (!res.ok) {
            throw new Error(String(res.status));
        }
        host.insertAdjacentHTML('afterend', await res.text());
        const root = host.nextElementSibling;
        document.documentElement.classList.add('nct-access-open');
        setup(root, true);
        root.querySelector('[data-nct-auth-view]:not([hidden]) input:not([type="hidden"])')?.focus();
    }

    const home = new URL(host.dataset.login).pathname;
    const join = home.replace('dang-nhap', 'dang-ky');
    document.addEventListener('click', (event) => {
        const link = event.target.closest?.('a[href]');
        const plain = !event.button && !event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey;
        if (!link || !plain || event.defaultPrevented || link.origin !== location.origin) {
            return;
        }
        if (![home, join].includes(link.pathname) || link.closest('[data-nct-auth]')) {
            return;
        }
        event.preventDefault();
        if (loading) {
            return;
        }
        loading = true;
        open(link)
            .catch(() => location.assign(link.href))
            .finally(() => {
                loading = false;
            });
    });
    document.addEventListener('keydown', (event) => {
        const root = event.key === 'Escape' && document.querySelector('[data-nct-auth]');
        if (root) {
            close(root);
        }
    });
})();
