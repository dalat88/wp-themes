(() => {
    'use strict';

    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
    const cfgEl = document.getElementById('svst-data');
    const cfg = cfgEl ? JSON.parse(cfgEl.textContent) : {};

    document.addEventListener(
        'error',
        (e) => {
            if (e.target instanceof HTMLImageElement) e.target.classList.add('m7-is-broken');
        },
        true
    );
    $$('img').forEach((img) => {
        if (img.complete && img.naturalWidth === 0 && img.src) img.classList.add('m7-is-broken');
    });

    $$('[data-theme-toggle]').forEach((btn) =>
        btn.addEventListener('click', () => {
            const root = document.documentElement;
            const dark = root.dataset.theme
                ? root.dataset.theme === 'dark'
                : matchMedia('(prefers-color-scheme: dark)').matches;
            root.dataset.theme = dark ? 'light' : 'dark';
            try {
                localStorage.setItem('svst-theme', root.dataset.theme);
            } catch (_) {}
        })
    );

    function initTabs(root) {
        $$('[data-tabs]', root).forEach((box) => {
            const tabs = $$('[data-tab]', box).filter((t) => t.closest('[data-tabs]') === box);
            const panels = $$('[data-panel]', box).filter((p) => p.closest('[data-tabs]') === box);
            const show = (key, push) => {
                tabs.forEach((t) => t.setAttribute('aria-selected', String(t.dataset.tab === key)));
                panels.forEach((p) => {
                    p.hidden = p.dataset.panel !== key;
                });
                if (push && box.hasAttribute('data-tabs-hash')) history.replaceState(null, '', '#' + key);
            };
            tabs.forEach((t) => t.addEventListener('click', () => show(t.dataset.tab, true)));
            $$('[data-tab-go]', box).forEach((b) =>
                b.addEventListener('click', () => {
                    show(b.dataset.tabGo, true);
                    box.scrollIntoView({ behavior: 'smooth', block: 'start' });
                })
            );
            const hash = location.hash.slice(1);
            if (box.hasAttribute('data-tabs-hash') && hash && tabs.some((t) => t.dataset.tab === hash && !t.disabled))
                show(hash, false);
        });
    }
    initTabs(document);

    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-collapse]');
        if (!btn) return;
        const box = btn.closest('[data-league]');
        const collapsed = box.classList.toggle('m7-is-collapsed');
        btn.setAttribute('aria-expanded', String(!collapsed));
    });

    function applyFilters(list) {
        const show = list.dataset.show || 'all';
        const q = (list.dataset.q || '').trim();
        let visible = 0;
        $$('[data-league]', list).forEach((league) => {
            const matchQ = !q || (league.dataset.search || '').includes(q);
            const rows = $$('[data-state]', league);
            const hasState = show === 'all' || rows.some((r) => r.dataset.state === show);
            const on = matchQ && hasState;
            league.hidden = !on;
            if (on) visible++;
        });
        const empty = $('[data-filter-empty]', list);
        if (empty) empty.hidden = visible > 0 || !$('[data-league]', list);
    }
    const norm = (s) => s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/g, 'd');

    $$('[data-filter]').forEach((btn) =>
        btn.addEventListener('click', () => {
            const scope = btn.closest('.m7-layout-main, .m7-wrap') || document;
            const list = $('[data-matchlist]', scope);
            if (!list) return;
            $$('[data-filter]', btn.parentElement).forEach((b) => {
                b.classList.toggle('m7-is-active', b === btn);
                b.setAttribute('aria-selected', String(b === btn));
            });
            list.dataset.show = btn.dataset.filter;
            applyFilters(list);
        })
    );
    $$('[data-league-search]').forEach((input) =>
        input.addEventListener('input', () => {
            const scope = input.closest('.m7-layout-main, .m7-wrap') || document;
            const list = $('[data-matchlist]', scope);
            if (!list) return;
            list.dataset.q = norm(input.value);
            applyFilters(list);
        })
    );
    $$('[data-matchlist]').forEach((list) => {
        if (list.dataset.show !== 'all') applyFilters(list);
    });

    $$('[data-dir-search]').forEach((input) =>
        input.addEventListener('input', () => {
            const q = norm(input.value.trim());
            $$('[data-directory] .m7-country').forEach((country) => {
                let hits = 0;
                $$('li', country).forEach((li) => {
                    li.hidden = !li.dataset.search.includes(q);
                    hits += li.hidden ? 0 : 1;
                });
                country.hidden = hits === 0;
                country.open = Boolean(q) && hits > 0;
            });
        })
    );

    $$('[data-rounds]').forEach((nav) => {
        const info = JSON.parse(nav.dataset.rounds);
        const select = $('[data-round-select]', nav);
        const body = $('[data-round-body]', nav.parentElement);
        const steps = $$('[data-round-step]', nav);
        const cache = {};
        let cur = info.current || 1;
        const sync = (i) => {
            cur = i;
            select.value = String(i);
            steps.forEach((a) => {
                const t = i + Number(a.dataset.roundStep);
                const ok = t >= 1 && t <= info.n;
                a.classList.toggle('m7-is-disabled', !ok);
                a.setAttribute('aria-disabled', String(!ok));
                a.href = '#vong-' + (ok ? t : i);
            });
        };
        const load = (i) => {
            if (!(i >= 1 && i <= info.n)) return;
            sync(i);
            if (i === info.current && !cache[i]) cache[i] = body.innerHTML;
            if (cache[i]) {
                body.innerHTML = cache[i];
                return;
            }
            body.setAttribute('aria-busy', 'true');
            body.style.opacity = '.45';
            fetch(`${cfg.rest}round?lg=${info.lg}&season=${info.season}&i=${i}`)
                .then((r) => (r.ok ? r.json() : Promise.reject(r.status)))
                .then((d) => {
                    cache[i] = d.html;
                    if (cur === i) body.innerHTML = d.html;
                })
                .catch(() => {})
                .finally(() => {
                    body.style.opacity = '';
                    body.removeAttribute('aria-busy');
                });
        };
        const fromHash = () => {
            const m = /^#vong-(\d+)$/.exec(location.hash);
            if (!m) return false;
            const tab = $('[data-tab="lich"]');
            if (tab && tab.getAttribute('aria-selected') !== 'true') tab.click();
            history.replaceState(null, '', '#vong-' + m[1]);
            load(Number(m[1]));
            return true;
        };
        select.addEventListener('change', () => {
            location.hash = 'vong-' + select.value;
        });
        addEventListener('hashchange', fromHash);
        sync(cur);
        fromHash();
    });

    $$('[data-nav-select]').forEach((el) =>
        el.addEventListener('change', () => {
            if (el.value) location.href = el.value;
        })
    );

    (() => {
        let pinned = null;
        const place = (tip) => {
            const btn = $('.m7-tip-btn', tip);
            const pop = $('.m7-tip-pop', tip);
            const r = btn.getBoundingClientRect();
            const w = pop.offsetWidth;
            const h = pop.offsetHeight;
            const left = Math.max(12, Math.min(r.left + r.width / 2 - w / 2, innerWidth - w - 12));
            const top = r.bottom + 8 + h > innerHeight && r.top - 8 - h > 0 ? r.top - 8 - h : r.bottom + 8;
            pop.style.left = left + 'px';
            pop.style.top = top + 'px';
        };
        const open = (tip, on) => {
            if (on) place(tip);
            tip.classList.toggle('m7-is-open', on);
            $('.m7-tip-btn', tip).setAttribute('aria-expanded', String(on));
        };
        document.addEventListener('mouseover', (e) => {
            const tip = e.target.closest && e.target.closest('.m7-tip');
            if (tip && !tip.classList.contains('m7-is-open')) open(tip, true);
        });
        document.addEventListener('mouseout', (e) => {
            const tip = e.target.closest && e.target.closest('.m7-tip');
            if (tip && tip !== pinned && !tip.contains(e.relatedTarget)) open(tip, false);
        });
        document.addEventListener('click', (e) => {
            const btn = e.target.closest && e.target.closest('.m7-tip-btn');
            if (pinned && (!btn || btn.parentElement !== pinned)) {
                open(pinned, false);
                pinned = null;
            }
            if (btn) {
                const tip = btn.parentElement;
                pinned = pinned === tip ? null : tip;
                open(tip, pinned === tip || tip.matches(':hover'));
                e.preventDefault();
                e.stopPropagation();
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && pinned) {
                open(pinned, false);
                pinned = null;
            }
        });
        addEventListener(
            'scroll',
            () => {
                $$('.m7-tip.m7-is-open').forEach((t) => open(t, false));
                pinned = null;
            },
            { passive: true, capture: true }
        );
    })();

    $$('[data-sport-filter]').forEach((bar) =>
        bar.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-sport]');
            if (!btn) return;
            $$('[data-sport]', bar).forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
            $$('[data-streams] [data-sport]').forEach((card) => {
                card.classList.toggle(
                    'm7-is-hidden',
                    Boolean(btn.dataset.sport) && card.dataset.sport !== btn.dataset.sport
                );
            });
        })
    );

    const scoreTargets = $$('[data-scores]');
    const visible = () => document.visibilityState === 'visible';

    async function pollScores() {
        if (!visible() || !cfg.rest) return;
        const day = scoreTargets[0].dataset.scores;
        try {
            const res = await fetch(cfg.rest + 'scores?d=' + encodeURIComponent(day), {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) return;
            const data = await res.json();
            $$('[data-live-count]').forEach((el) => {
                el.textContent = data.live;
            });
            scoreTargets.forEach((target) =>
                $$('[data-mid]', target).forEach((row) => {
                    const s = data.scores[row.dataset.mid];
                    if (s) patchRow(row, s);
                })
            );
        } catch (_) {}
    }

    function patchRow(row, [gh, ga, state, label, ht]) {
        const ghEl = $('[data-gh]', row);
        const gaEl = $('[data-ga]', row);
        const changed =
            (ghEl && gh !== null && ghEl.textContent.trim() !== '' && ghEl.textContent.trim() !== String(gh)) ||
            (gaEl && ga !== null && gaEl.textContent.trim() !== '' && gaEl.textContent.trim() !== String(ga));
        if (ghEl && gh !== null) ghEl.textContent = gh;
        if (gaEl && ga !== null) gaEl.textContent = ga;
        const box = $('[data-score]', row);
        if (box && gh !== null) {
            box.classList.remove('m7-is-empty');
            const dash = $('i', box);
            if (dash) dash.textContent = '-';
        }
        const labelEl = $('[data-label]', row);
        if (labelEl) labelEl.textContent = label;
        const htEl = $('[data-ht]', row);
        if (htEl && ht) htEl.textContent = 'HT ' + ht;
        if (row.dataset.state !== state) {
            row.classList.remove('m7-is-' + row.dataset.state);
            row.classList.add('m7-is-' + state);
            row.dataset.state = state;
        }
        if (changed) {
            row.classList.remove('m7-is-flash');
            void row.offsetWidth;
            row.classList.add('m7-is-flash');
        }
    }

    if (scoreTargets.length) {
        setTimeout(pollScores, 3000);
        setInterval(pollScores, 30000);
    }

    const swaps = $$('[data-swap][data-refresh]');
    if (swaps.length) {
        const every = Math.max(20, Math.min(...swaps.map((el) => Number(el.dataset.refresh) || 60))) * 1000;
        setInterval(async () => {
            if (!visible()) return;
            try {
                const url = location.pathname + location.search + (location.search ? '&' : '?') + '_r=' + Date.now();
                const res = await fetch(url, { cache: 'no-store', headers: { 'X-SVST-Refresh': '1' } });
                if (!res.ok) return;
                const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                $$('[data-swap]').forEach((el) => {
                    const fresh = doc.querySelector('[data-swap="' + el.dataset.swap + '"]');
                    if (!fresh) return;
                    if (el.hidden) fresh.hidden = true;
                    el.replaceWith(fresh);
                    initTabs(fresh);
                });
            } catch (_) {}
        }, every);
    }

    const countdowns = $$('[data-countdown]');
    if (countdowns.length) {
        const pad = (n) => String(n).padStart(2, '0');
        const tick = () =>
            countdowns.forEach((el) => {
                const left = Number(el.dataset.countdown) * 1000 - Date.now();
                if (left <= 0) {
                    el.textContent = '';
                    return;
                }
                const s = Math.floor(left / 1000);
                const parts = [
                    [Math.floor(s / 86400), 'Ngày'],
                    [Math.floor(s / 3600) % 24, 'Giờ'],
                    [Math.floor(s / 60) % 60, 'Phút'],
                    [s % 60, 'Giây'],
                ].filter(([v], i) => i > 0 || v > 0);
                el.innerHTML = parts
                    .map(([v, unit]) => '<span><b>' + pad(v) + '</b><small>' + unit + '</small></span>')
                    .join('');
            });
        tick();
        setInterval(tick, 1000);
    }

    const dialog = $('[data-yt-dialog]');
    if (dialog) {
        const player = $('[data-yt-player]', dialog);
        const close = () => {
            dialog.close();
        };
        document.addEventListener('click', (e) => {
            const card = e.target.closest('[data-yt]');
            if (!card) return;
            const id = encodeURIComponent(card.dataset.yt);
            $('[data-yt-title]', dialog).textContent = card.dataset.title || '';
            player.innerHTML =
                '<iframe src="https://www.youtube-nocookie.com/embed/' +
                id +
                '?autoplay=1&rel=0" title="Video" allow="autoplay; encrypted-media; picture-in-picture; fullscreen"></iframe>';
            dialog.showModal();
        });
        $('[data-yt-close]', dialog).addEventListener('click', close);
        dialog.addEventListener('click', (e) => {
            if (e.target === dialog) close();
        });
        dialog.addEventListener('close', () => {
            player.innerHTML = '';
        });
    }

    const video = $('video[data-hls]');
    if (video) {
        const buttons = $$('[data-hls-switch] [data-src]');
        const sources = buttons.length ? buttons.map((b) => b.dataset.src) : [video.dataset.hls];
        const msg = $('[data-hls-msg]');
        const dead = new Set();
        let hls;
        let current = 0;
        let load;
        const fail = (i) => {
            dead.add(i);
            if (buttons[i]) buttons[i].classList.add('m7-is-dead');
            const next = sources.findIndex((_, j) => !dead.has(j));
            if (next >= 0) load(next);
            else if (msg) {
                msg.hidden = false;
                video.classList.add('m7-is-dead');
                goBack();
            }
        };
        let timer = null;
        const cd = $('[data-hls-countdown]');
        const stopBack = () => {
            clearInterval(timer);
            timer = null;
            if (cd) cd.hidden = true;
        };
        const goBack = () => {
            const back = msg && msg.dataset.hlsBack;
            if (!back || timer) return;
            let n = 6;
            if (cd) cd.hidden = false;
            const tick = () => {
                if (cd) $('b', cd).textContent = String(n);
                if (n-- <= 0) {
                    stopBack();
                    location.href = back;
                }
            };
            tick();
            timer = setInterval(tick, 1000);
        };
        const stay = $('[data-hls-stay]');
        if (stay) stay.addEventListener('click', stopBack);
        load = (i) => {
            current = i;
            buttons.forEach((b, j) => b.setAttribute('aria-pressed', String(i === j)));
            if (msg) msg.hidden = true;
            video.classList.remove('m7-is-dead');
            if (hls) {
                hls.destroy();
                hls = null;
            }
            if (window.Hls && window.Hls.isSupported()) {
                const { Events, ErrorTypes } = window.Hls;
                const own = new window.Hls({
                    lowLatencyMode: false,
                    backBufferLength: 20,
                    maxBufferLength: 30,
                    liveSyncDurationCount: 1,
                    manifestLoadingMaxRetry: 1,
                    levelLoadingMaxRetry: 4,
                    fragLoadingMaxRetry: 6,
                });
                hls = own;
                let retries = 0;
                own.on(Events.FRAG_BUFFERED, () => {
                    retries = 0;
                });
                own.on(Events.ERROR, (_, data) => {
                    if (!data.fatal || hls !== own) return;
                    const opened = own.levels && own.levels.length;
                    if (opened && retries++ < 3) {
                        if (data.type === ErrorTypes.MEDIA_ERROR) own.recoverMediaError();
                        else setTimeout(() => hls === own && own.startLoad(), 1500 * retries);
                        return;
                    }
                    fail(i);
                });
                hls.loadSource(sources[i]);
                hls.attachMedia(video);
            } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
                video.onerror = () => fail(i);
                video.src = sources[i];
            }
            video.play().catch(() => {});
        };
        let started = false;
        const start = () => {
            if (started || !visible()) return;
            started = true;
            load(0);
        };
        if (window.Hls || video.canPlayType('application/vnd.apple.mpegurl')) start();
        else window.addEventListener('load', start, { once: true });
        document.addEventListener('visibilitychange', start);

        let inView = true;
        let resting = false;
        let restTimer = null;
        const rest = () => {
            clearTimeout(restTimer);
            if (!hls) return;
            if (inView && visible()) {
                if (!resting) return;
                resting = false;
                load(current);
                return;
            }
            restTimer = setTimeout(() => {
                if (!hls || !video.muted || video.paused) return;
                resting = true;
                hls.stopLoad();
                video.pause();
            }, 15000);
        };
        document.addEventListener('visibilitychange', rest);
        new IntersectionObserver(([entry]) => {
            inView = entry.isIntersecting;
            rest();
        }).observe(video);

        buttons.forEach((btn, i) =>
            btn.addEventListener('click', () => {
                dead.delete(i);
                btn.classList.remove('m7-is-dead');
                load(i);
            })
        );
        const box = video.closest('.m7-hls-box');
        const fill = (on) => {
            box.classList.toggle('m7-is-full', on);
            document.documentElement.classList.toggle('m7-is-locked', on);
        };
        const toggleFull = () => {
            if (document.fullscreenElement) {
                document.exitFullscreen();
                return;
            }
            if (box.classList.contains('m7-is-full')) fill(false);
            else if (box.requestFullscreen) box.requestFullscreen().catch(() => fill(true));
            else fill(true);
        };
        $('[data-hls-fs]', box).addEventListener('click', toggleFull);
        video.addEventListener('dblclick', (e) => {
            e.preventDefault();
            toggleFull();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && box.classList.contains('m7-is-full')) fill(false);
        });
        document.addEventListener('fullscreenchange', () => {
            if (document.fullscreenElement === video) document.exitFullscreen().then(() => fill(true), () => fill(true));
        });
        video.addEventListener('webkitbeginfullscreen', () => {
            video.webkitExitFullscreen();
            fill(true);
        });
        const retry = $('[data-hls-retry]');
        if (retry)
            retry.addEventListener('click', () => {
                stopBack();
                dead.clear();
                buttons.forEach((b) => b.classList.remove('m7-is-dead'));
                load(current);
            });
    }
})();
