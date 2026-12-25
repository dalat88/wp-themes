(function () {
    'use strict';

    var cfg = (function () {
        var data = document.getElementById('goli-member-data');
        try {
            return data ? JSON.parse(data.textContent) : {};
        } catch (e) {
            return {};
        }
    })();
    var $ = function (sel, root) {
        return (root || document).querySelector(sel);
    };
    var $$ = function (sel, root) {
        return Array.prototype.slice.call((root || document).querySelectorAll(sel));
    };

    var chat = $('[data-chat]');
    if (chat && window.fetch && cfg.chat) {
        var log = $('[data-chat-log]', chat);
        var form = $('[data-chat-form]', chat);
        var input = $('input', form);
        var sendBtn = $('button', form);
        var meBtn = $('[data-chat-me]', chat);
        var acct = $('[data-chat-acct]', chat);
        var guest = $('[data-chat-guest]', chat);
        var picker = $('[data-chat-picker]', chat);
        var room = chat.dataset.room;
        var lastId = 0;
        var chatTimer = null;
        var chatBusy = false;
        var chatSeen = true;
        var quiet = 0;
        var session = { in: false };
        var avs = {};
        var newBtn = null;
        var pad = function (n) {
            return (n < 10 ? '0' : '') + n;
        };
        var hhmm = function (ts) {
            var d = new Date(ts * 1000);
            return pad(d.getHours()) + ':' + pad(d.getMinutes());
        };
        var atBottom = function () {
            return log.scrollHeight - log.scrollTop - log.clientHeight < 40;
        };
        var el = function (tag, cls, text) {
            var n = document.createElement(tag);
            if (cls) {
                n.className = cls;
            }
            if (text !== undefined) {
                n.textContent = text;
            }
            return n;
        };
        var toBottom = function () {
            log.scrollTop = log.scrollHeight;
            if (newBtn) {
                newBtn.remove();
                newBtn = null;
            }
        };
        var system = function (text, error) {
            var li = el('li', 'goli-when-system' + (error ? ' goli-when-error' : ''), text);
            log.appendChild(li);
            if (error) {
                toBottom();
                setTimeout(function () {
                    li.remove();
                }, 5000);
            }
            return li;
        };

        var avatar = function (u, name) {
            var a = avs[u] || {};
            var box = el('span', 'goli-chatter-facepic');
            if (a.a) {
                var img = el('img');
                img.src = a.a;
                img.alt = 'Ảnh đại diện';
                img.width = img.height = 32;
                img.loading = 'lazy';
                img.decoding = 'async';
                if (a.p) {
                    img.className = 'goli-when-photo';
                }
                box.appendChild(img);
            } else if (a.e) {
                box.classList.add('goli-when-emoji');
                box.textContent = a.e;
            } else {
                var h = 0;
                for (var i = 0; i < name.length; i++) {
                    h = (h * 31 + name.charCodeAt(i)) % 360;
                }
                box.style.background = 'hsl(' + h + ' 55% 42%)';
                box.textContent = (name.trim()[0] || '?').toUpperCase();
            }
            return box;
        };
        var group = function (li) {
            if (!li || !li.dataset.id) {
                return;
            }
            var prev = li.previousElementSibling;
            li.classList.toggle(
                'goli-when-cont',
                !!prev && prev.dataset.u === li.dataset.u && li.dataset.at - prev.dataset.at < 300
            );
        };
        var delButton = function (li) {
            if (!session.mod || $('.goli-chatter-trash', li)) {
                return;
            }
            var x = el('button', 'goli-chatter-trash', '×');
            x.type = 'button';
            x.setAttribute('aria-label', 'Xoá tin nhắn');
            $('.goli-chatter-content', li).appendChild(x);
        };
        var add = function (m) {
            if ($('[data-id="' + m.id + '"]', log)) {
                return;
            }
            var empty = $('.goli-when-empty', log);
            if (empty) {
                empty.remove();
            }
            var li = el('li', session.in && m.u === session.id ? 'goli-when-me' : '');
            li.dataset.id = m.id;
            li.dataset.u = m.u;
            li.dataset.at = m.at;
            var body = el('div', 'goli-chatter-content');
            var meta = el('span', 'goli-chatter-detail');
            var time = el('time', '', hhmm(m.at));
            time.dateTime = new Date(m.at * 1000).toISOString();
            meta.appendChild(el('b', '', m.n));
            meta.appendChild(time);
            body.appendChild(meta);
            body.appendChild(el('div', 'goli-chatter-words', m.t));
            li.appendChild(avatar(m.u, m.n));
            li.appendChild(body);
            delButton(li);
            var next = $$('[data-id]', log).filter(function (o) {
                return Number(o.dataset.id) > m.id;
            })[0];
            log.insertBefore(li, next || null);
            group(li);
            group(li.nextElementSibling);
            var all = $$('[data-id]', log);
            while (all.length > 300) {
                all.shift().remove();
            }
        };
        var showNew = function () {
            if (newBtn) {
                return;
            }
            newBtn = el('button', 'goli-chatter-newest', 'Tin nhắn mới ↓');
            newBtn.type = 'button';
            newBtn.addEventListener('click', toBottom);
            chat.appendChild(newBtn);
        };
        log.addEventListener('scroll', function () {
            if (newBtn && atBottom()) {
                newBtn.remove();
                newBtn = null;
            }
        });
        var takeAvatars = function (map) {
            Object.keys(map || {}).forEach(function (u) {
                avs[u] = map[u];
            });
        };

        var feedOk = !!cfg.chatFeed;
        var fetchRoom = function () {
            var rest = function () {
                return fetch(cfg.chat + '?room=' + encodeURIComponent(room) + '&after=' + lastId + '&_=' + Date.now(), {
                    credentials: 'omit',
                    cache: 'no-store',
                }).then(function (res) {
                    return res.ok ? res.json() : null;
                });
            };
            if (!lastId || !feedOk) {
                return rest();
            }
            var since = lastId;
            return fetch(cfg.chatFeed + encodeURIComponent(room) + '.json', { credentials: 'omit', cache: 'no-cache' })
                .then(function (res) {
                    if (res.status === 404) {
                        return { m: [] };
                    }
                    if (!res.ok) {
                        feedOk = false;
                        return rest();
                    }
                    return res.json().then(function (data) {
                        var m = (data.m || []).filter(function (x) {
                            return x.id > since;
                        });
                        if (m.length && m.length === (data.m || []).length && data.m.length >= 50) {
                            return rest();
                        }
                        data.m = m;
                        return data;
                    });
                })
                .catch(function () {
                    feedOk = false;
                    return rest();
                });
        };
        var pull = function () {
            if (chatBusy || document.hidden) {
                return;
            }
            chatBusy = true;
            var asked = room;
            var first = !lastId && !$('[data-id]', log);
            fetchRoom()
                .then(function (data) {
                    if (!data || asked !== room) {
                        return;
                    }
                    var stick = atBottom();
                    takeAvatars(data.a);
                    (data.m || []).forEach(function (m) {
                        add(m);
                        lastId = Math.max(lastId, m.id);
                    });
                    if (first && !lastId) {
                        lastId = 1;
                    }
                    (data.d || []).forEach(function (id) {
                        var li = $('[data-id="' + id + '"]', log);
                        if (li) {
                            var nx = li.nextElementSibling;
                            li.remove();
                            group(nx);
                        }
                    });
                    if (first && !(data.m || []).length && !$('.goli-when-empty', log)) {
                        system('Chưa có tin nhắn nào trong 48 giờ qua. Hãy là người đầu tiên!').classList.add(
                            'goli-when-empty'
                        );
                    }
                    if ((data.m || []).length) {
                        quiet = 0;
                        if (first || stick) {
                            toBottom();
                        } else {
                            showNew();
                        }
                    }
                })
                .catch(function () {})
                .finally(function () {
                    chatBusy = false;
                });
        };
        var loop = function () {
            clearTimeout(chatTimer);
            if (document.hidden) {
                return;
            }
            pull();
            chatTimer = setTimeout(loop, chatSeen ? Math.min(3000 + quiet * 1000, 15000) : 20000);
            quiet += 1;
        };
        if (window.IntersectionObserver) {
            new IntersectionObserver(function (en) {
                var was = chatSeen;
                chatSeen = en[0].isIntersecting;
                if (chatSeen && !was) {
                    quiet = 0;
                    loop();
                }
            }).observe(chat);
        }
        input.addEventListener('focus', function () {
            quiet = 0;
            loop();
        });

        var paintMe = function () {
            var old = $('.goli-chatter-facepic', meBtn);
            var fresh = avatar(session.id, session.name);
            if (old) {
                meBtn.replaceChild(fresh, old);
            } else {
                meBtn.insertBefore(fresh, meBtn.firstChild);
            }
            $$('li[data-u="' + session.id + '"]', log).forEach(function (li) {
                li.replaceChild(avatar(session.id, session.name), $('.goli-chatter-facepic', li));
            });
        };
        var apply = function (s) {
            session = s && s.in ? s : { in: false };
            acct.hidden = !session.in;
            guest.hidden = session.in;
            input.disabled = sendBtn.disabled = !session.in;
            input.placeholder = session.in ? 'Nhập tin nhắn…' : 'Đăng nhập để trò chuyện';
            if (session.in) {
                avs[session.id] = session.avatar || {};
                $('[data-chat-name]', chat).textContent = session.name;
                $('[data-chat-logout]', chat).href = session.logout;
                paintMe();
            } else {
                picker.hidden = true;
            }
            $$('[data-id]', log).forEach(function (li) {
                li.classList.toggle('goli-when-me', session.in && Number(li.dataset.u) === session.id);
                delButton(li);
            });
        };
        var loadSession = function () {
            var body = new URLSearchParams({ action: 'golic_chat_session', back: chat.dataset.back || location.href });
            return fetch(cfg.ajax, { method: 'POST', credentials: 'same-origin', cache: 'no-store', body: body })
                .then(function (res) {
                    return res.json();
                })
                .then(apply)
                .catch(function () {});
        };
        var authed = function (url, opts, retried) {
            opts.credentials = 'same-origin';
            opts.cache = 'no-store';
            opts.headers = Object.assign({}, opts.headers, { 'X-WP-Nonce': session.nonce || '' });
            return fetch(url, opts).then(function (res) {
                return res
                    .json()
                    .catch(function () {
                        return {};
                    })
                    .then(function (data) {
                        if (!retried && (data.code === 'rest_cookie_invalid_nonce' || res.status === 401)) {
                            return loadSession().then(function () {
                                return session.in ? authed(url, opts, true) : data;
                            });
                        }
                        return data;
                    });
            });
        };

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var text = input.value.trim();
            if (!text || !session.in || form.classList.contains('goli-when-busy')) {
                return;
            }
            form.classList.add('goli-when-busy');
            authed(cfg.chat, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ room: room, message: text }),
            })
                .then(function (data) {
                    if (data && data.m) {
                        input.value = '';
                        takeAvatars(data.a);
                        add(data.m);
                        toBottom();
                    } else {
                        system((data && data.message) || 'Không gửi được, vui lòng thử lại.', true);
                    }
                })
                .catch(function () {
                    system('Lỗi kết nối, vui lòng thử lại.', true);
                })
                .finally(function () {
                    form.classList.remove('goli-when-busy');
                    input.focus();
                });
        });

        log.addEventListener('click', function (e) {
            var x = e.target.closest('.goli-chatter-trash');
            if (!x) {
                return;
            }
            var li = x.closest('[data-id]');
            authed(cfg.chat + '/' + li.dataset.id, { method: 'DELETE' }).then(function (data) {
                if (data.ok) {
                    var nx = li.nextElementSibling;
                    li.remove();
                    group(nx);
                }
            });
        });

        var pickerMsg = $('[data-chat-picker-msg]', picker);
        var savePick = function (opts) {
            pickerMsg.textContent = 'Đang lưu…';
            authed(cfg.chat + '/avatar', opts)
                .then(function (data) {
                    if (data && data.avatar) {
                        session.avatar = data.avatar;
                        avs[session.id] = data.avatar;
                        paintMe();
                        pickerMsg.textContent = '';
                        picker.hidden = true;
                        meBtn.setAttribute('aria-expanded', 'false');
                    } else {
                        pickerMsg.textContent = (data && data.message) || 'Không lưu được, thử lại nhé.';
                    }
                })
                .catch(function () {
                    pickerMsg.textContent = 'Lỗi kết nối, thử lại nhé.';
                });
        };
        var buildPicker = function () {
            var grid = $('[data-chat-picker-grid]', picker);
            if (grid.children.length) {
                return;
            }
            var opt = function (key, label, fill) {
                var b = el('button', 'goli-chatter-option');
                b.type = 'button';
                b.dataset.pick = key;
                b.title = label;
                b.setAttribute('aria-label', label);
                fill(b);
                grid.appendChild(b);
            };
            opt('', 'Chữ cái đầu tên', function (b) {
                b.textContent = (session.name.trim()[0] || '?').toUpperCase();
                b.classList.add('goli-when-letter');
            });
            (session.teams || []).forEach(function (t) {
                opt(t.k, t.n, function (b) {
                    var i = el('img');
                    i.src = t.a;
                    i.alt = '';
                    i.width = i.height = 30;
                    b.appendChild(i);
                });
            });
            (session.emoji || []).forEach(function (e) {
                opt('e:' + e, e, function (b) {
                    b.textContent = e;
                    b.classList.add('goli-when-emoji');
                });
            });
        };
        meBtn.addEventListener('click', function () {
            if (!session.in) {
                return;
            }
            buildPicker();
            picker.hidden = !picker.hidden;
            meBtn.setAttribute('aria-expanded', picker.hidden ? 'false' : 'true');
            pickerMsg.textContent = '';
        });
        picker.addEventListener('click', function (e) {
            var b = e.target.closest('[data-pick]');
            if (b) {
                savePick({
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ pick: b.dataset.pick }),
                });
            }
            if (e.target.closest('[data-chat-picker-close]')) {
                picker.hidden = true;
                meBtn.setAttribute('aria-expanded', 'false');
            }
        });
        $('[data-chat-upload]', picker).addEventListener('change', function () {
            var f = this.files && this.files[0];
            this.value = '';
            if (!f) {
                return;
            }
            if (f.size > 2 * 1024 * 1024) {
                pickerMsg.textContent = 'Ảnh tối đa 2 MB.';
                return;
            }
            var fd = new FormData();
            fd.append('file', f);
            savePick({ method: 'POST', body: fd });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !picker.hidden) {
                picker.hidden = true;
                meBtn.setAttribute('aria-expanded', 'false');
                meBtn.focus();
            }
        });

        document.addEventListener('goli:room', function (e) {
            var d = e.detail || {};
            if (!d.room || d.room === room) {
                return;
            }
            room = d.room;
            lastId = 0;
            log.textContent = '';
            var sp = $('[data-chat-sport]', chat);
            if (sp && d.label) {
                sp.textContent = d.label;
            }
            loop();
        });
        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                clearTimeout(chatTimer);
                return;
            }
            loadSession();
            loop();
        });
        loadSession();
        loop();
    }

    $$('.goli-selfarea input[type="password"]').forEach(function (inp) {
        var wrap = document.createElement('span');
        var eye = document.createElement('button');
        wrap.className = 'goli-passbox';
        eye.type = 'button';
        eye.className = 'goli-showpass';
        eye.setAttribute('aria-pressed', 'false');
        eye.setAttribute('aria-label', 'Hiện mật khẩu');
        eye.innerHTML =
            '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="goli-showpass-slash" d="M4 4l16 16"/></svg>';
        inp.parentNode.insertBefore(wrap, inp);
        wrap.appendChild(inp);
        wrap.appendChild(eye);
        eye.addEventListener('click', function () {
            var show = inp.type === 'password';
            inp.type = show ? 'text' : 'password';
            eye.setAttribute('aria-pressed', show ? 'true' : 'false');
            eye.setAttribute('aria-label', show ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
            inp.focus();
        });
    });

    $$('[data-acc-tabs]').forEach(function (box) {
        var tabs = $$('[role="tab"]', box);
        var pick = function (tab) {
            tabs.forEach(function (o) {
                var on = o === tab;
                o.setAttribute('aria-selected', on ? 'true' : 'false');
                o.tabIndex = on ? 0 : -1;
                document.getElementById(o.getAttribute('aria-controls')).hidden = !on;
            });
        };
        box.addEventListener('click', function (e) {
            var tab = e.target.closest('[role="tab"]');
            if (tab) {
                pick(tab);
            }
        });
        box.addEventListener('keydown', function (e) {
            var i = tabs.indexOf(e.target);
            var step = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
            if (i < 0 || !step) {
                return;
            }
            var next = tabs[(i + step + tabs.length) % tabs.length];
            pick(next);
            next.focus();
        });
    });

    var acc = $('[data-account]');
    if (acc && window.fetch) {
        var accAv = $('[data-acc-av]', acc);
        var accMsg = $('[data-acc-msg]', acc);
        var accSave = function (opts, done) {
            accMsg.className = 'goli-selfarea-msg';
            accMsg.textContent = 'Đang lưu…';
            opts.headers = Object.assign({ 'X-WP-Nonce': acc.dataset.nonce }, opts.headers || {});
            opts.credentials = 'same-origin';
            fetch(acc.dataset.api, opts)
                .then(function (r) {
                    return r.json().then(function (d) {
                        return { ok: r.ok, d: d };
                    });
                })
                .then(function (res) {
                    if (!res.ok) {
                        throw new Error((res.d && res.d.message) || 'Không lưu được.');
                    }
                    var a = res.d.avatar || {};
                    accAv.className = 'goli-selfarea-av' + (a.e ? ' goli-when-emoji' : '') + (a.p ? ' goli-when-photo' : '');
                    accAv.textContent = '';
                    if (a.a) {
                        var img = document.createElement('img');
                        img.src = a.a;
                        img.alt = 'Ảnh đại diện';
                        img.width = img.height = 104;
                        accAv.appendChild(img);
                    } else {
                        accAv.textContent =
                            a.e || ($('[data-acc-name]', acc).textContent.trim()[0] || '?').toUpperCase();
                    }
                    if (done) {
                        done();
                    }
                    accMsg.textContent = 'Đã cập nhật ảnh đại diện.';
                })
                .catch(function (e) {
                    accMsg.className = 'goli-selfarea-msg goli-when-err';
                    accMsg.textContent = e.message;
                });
        };
        acc.addEventListener('click', function (e) {
            var b = e.target.closest('[data-pick]');
            if (!b) {
                return;
            }
            accSave(
                {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ pick: b.dataset.pick }),
                },
                function () {
                    $$('[data-pick]', acc).forEach(function (o) {
                        o.classList.toggle('goli-when-on', o === b);
                    });
                }
            );
        });
        $('[data-acc-upload]', acc).addEventListener('change', function () {
            var f = this.files && this.files[0];
            this.value = '';
            if (!f) {
                return;
            }
            if (f.size > 2 * 1024 * 1024) {
                accMsg.className = 'goli-selfarea-msg goli-when-err';
                accMsg.textContent = 'Ảnh tối đa 2 MB.';
                return;
            }
            var fd = new FormData();
            fd.append('file', f);
            accSave({ method: 'POST', body: fd }, function () {
                $$('[data-pick]', acc).forEach(function (o) {
                    o.classList.remove('goli-when-on');
                });
            });
        });
    }
})();
