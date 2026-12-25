(function () {
    'use strict';

    function jsonData(id) {
        var el = document.getElementById(id);
        try {
            return el ? JSON.parse(el.textContent) : null;
        } catch (e) {
            return null;
        }
    }

    var cfg = jsonData('skt-data') || {};
    var root = document.documentElement;
    var store = {
        get: function (k) {
            try {
                return localStorage.getItem(k);
            } catch (e) {
                return null;
            }
        },
        set: function (k, v) {
            try {
                localStorage.setItem(k, v);
            } catch (e) {}
        },
    };

    function $$(sel, ctx) {
        return Array.prototype.slice.call((ctx || document).querySelectorAll(sel));
    }
    function pad(n) {
        return (n < 10 ? '0' : '') + n;
    }
    function esc(s) {
        return String(s).replace(/[&<>"]/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c];
        });
    }
    function getJSON(url, opts) {
        var o = { headers: { Accept: 'application/json' } };
        if (opts) {
            o.cache = opts.cache;
        }
        return fetch(url, o).then(function (r) {
            return r.ok ? r.json() : null;
        });
    }

    var menuBtn = document.querySelector('.skt-menubtn');
    var nav = document.getElementById('skt-menu');
    if (menuBtn && nav) {
        menuBtn.addEventListener('click', function () {
            var open = nav.classList.toggle('skt-has-open');
            menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && nav.classList.contains('skt-has-open')) {
                nav.classList.remove('skt-has-open');
                menuBtn.setAttribute('aria-expanded', 'false');
                menuBtn.focus();
            }
        });
    }

    function evenSides() {
        var l = document.querySelector('.skt-sidepart-l'),
            r = document.querySelector('.skt-sidepart-tier');
        if (!l || !r) {
            return;
        }
        [l, r].forEach(function (s) {
            var last = s.lastElementChild;
            if (last) {
                last.style.minHeight = '';
            }
        });
        if (Math.abs(l.getBoundingClientRect().top - r.getBoundingClientRect().top) > 2) {
            return;
        }
        var short = l.offsetHeight < r.offsetHeight ? l : r,
            diff = Math.abs(l.offsetHeight - r.offsetHeight);
        var last = short.lastElementChild;
        if (last && diff > 0) {
            last.style.minHeight = last.offsetHeight + diff + 'px';
        }
    }
    evenSides();
    window.addEventListener('load', evenSides);
    window.addEventListener('resize', function () {
        clearTimeout(evenSides.t);
        evenSides.t = setTimeout(evenSides, 150);
    });
    document.addEventListener(
        'toggle',
        function (e) {
            if (e.target.closest && e.target.closest('.skt-sidepart')) {
                evenSides();
            }
        },
        true
    );

    function digitMode(board) {
        return (board && board.dataset.digits) || '0';
    }
    function showNum(el, mode) {
        var n = el.getAttribute('data-n');
        if (n) {
            el.textContent = mode === '0' ? n : n.slice(-parseInt(mode, 10));
        }
    }
    function applyDigits(board, mode) {
        board.dataset.digits = mode;
        $$('.skt-cipher[data-n]', board).forEach(function (el) {
            showNum(el, mode);
        });
        $$('.skt-switcher button', board).forEach(function (b) {
            b.setAttribute('aria-pressed', b.getAttribute('data-digits') === mode ? 'true' : 'false');
        });
    }
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.skt-switcher button[data-digits]');
        var board = btn && btn.closest('.skt-ledger');
        if (board) {
            applyDigits(board, btn.getAttribute('data-digits'));
        }
    });

    document.addEventListener('click', function (e) {
        var el = e.target.closest('.skt-cipher[data-l], .skt-couple[data-l]');
        if (!el) {
            return;
        }
        var scope = el.closest('.skt-ledger') || document;
        var l = el.getAttribute('data-l');
        var on = !el.classList.contains('skt-has-hl');
        $$('.skt-has-hl', scope).forEach(function (x) {
            x.classList.remove('skt-has-hl');
        });
        if (on) {
            $$('[data-l="' + l + '"]', scope).forEach(function (x) {
                x.classList.add('skt-has-hl');
            });
        }
    });

    function showLotoTab(loto, key) {
        $$('[data-skt-lt]', loto).forEach(function (t) {
            t.setAttribute('aria-selected', t.getAttribute('data-skt-lt') === key ? 'true' : 'false');
        });
        $$('[data-lt]', loto).forEach(function (p) {
            p.hidden = p.getAttribute('data-lt') !== key;
        });
    }
    document.addEventListener('click', function (e) {
        var tab = e.target.closest('[data-skt-lt]');
        if (!tab) {
            return;
        }
        var key = tab.getAttribute('data-skt-lt');
        var board = tab.closest('.skt-ledger');
        if (board) {
            board.dataset.lt = key;
        }
        showLotoTab(tab.closest('.skt-couplets'), key);
    });

    var zoomed = null;
    var ZMIN = 0.8,
        ZMAX = 2.6;
    function zoomLevel() {
        var z = parseFloat(store.get('skt-enlarge') || '');
        return z >= ZMIN && z <= ZMAX ? z : window.innerWidth < 700 ? 1.1 : 1.5;
    }
    function curZoom() {
        return parseFloat(zoomed.style.getPropertyValue('--z')) || zoomLevel();
    }
    function setZoom(board, z) {
        z = Math.round(Math.min(ZMAX, Math.max(ZMIN, z)) * 10) / 10;
        board.style.setProperty('--z', z);
        var out = board.querySelector('[data-skt-zv]');
        if (out) {
            out.textContent = Math.round(z * 100) + '%';
        }
        store.set('skt-enlarge', String(z));
    }
    function zoomBar() {
        var bar = document.createElement('div');
        bar.className = 'skt-enlargebar';
        bar.innerHTML = [
            '<button type="button" data-skt-z="-1" aria-label="Chữ nhỏ hơn">A−</button>',
            '<output data-skt-zv></output>',
            '<button type="button" data-skt-z="1" aria-label="Chữ lớn hơn">A+</button>',
            '<button type="button" data-skt-z="0" class="skt-enlargebar-leave" aria-label="Thoát toàn màn hình">✕</button>',
        ].join('');
        return bar;
    }
    function openZoom(board) {
        if (zoomed) {
            closeZoom();
        }
        zoomed = board;
        board.classList.add('skt-has-zoom');
        board.appendChild(zoomBar());
        setZoom(board, zoomLevel());
        root.classList.add('skt-noscroll');
        if (board.requestFullscreen) {
            board
                .requestFullscreen()
                .then(function () {
                    board.dataset.fs = '1';
                })
                .catch(function () {});
        }
    }
    function closeZoom() {
        var board = zoomed;
        if (!board) {
            return;
        }
        zoomed = null;
        board.classList.remove('skt-has-zoom');
        board.style.removeProperty('--z');
        delete board.dataset.fs;
        $$('.skt-enlargebar', board).forEach(function (b) {
            b.remove();
        });
        root.classList.remove('skt-noscroll');
        if (document.fullscreenElement && document.exitFullscreen) {
            document.exitFullscreen().catch(function () {});
        }
    }
    document.addEventListener('click', function (e) {
        var open = e.target.closest('[data-skt-zoom]');
        if (open) {
            var b = open.closest('.skt-ledger');
            if (b === zoomed) {
                closeZoom();
            } else {
                openZoom(b);
            }
            return;
        }
        var z = e.target.closest('[data-skt-z]');
        if (z && zoomed) {
            var step = +z.getAttribute('data-skt-z');
            if (!step) {
                closeZoom();
            } else {
                setZoom(zoomed, curZoom() + step * 0.1);
            }
        }
    });
    document.addEventListener('keydown', function (e) {
        if (!zoomed) {
            return;
        }
        if (e.key === 'Escape') {
            closeZoom();
        }
        if (e.key === '+' || e.key === '=') {
            setZoom(zoomed, curZoom() + 0.1);
        }
        if (e.key === '-') {
            setZoom(zoomed, curZoom() - 0.1);
        }
    });
    document.addEventListener('fullscreenchange', function () {
        if (!document.fullscreenElement && zoomed && zoomed.dataset.fs) {
            closeZoom();
        }
    });

    function dateSlug(iso) {
        var p = iso.split('-');
        return p.length === 3 ? p[2] + '-' + p[1] + '-' + p[0] : '';
    }
    document.addEventListener('change', function (e) {
        var input = e.target.closest('[data-skt-date-nav]');
        if (input && input.value) {
            location.href = input.getAttribute('data-skt-date-nav').replace('01-01-2000', dateSlug(input.value));
            return;
        }
        var goto = e.target.closest('[data-skt-goto] select');
        if (goto && goto.value) {
            location.href = goto.value;
        }
    });

    var pageDate = (function () {
        var m = (location.pathname + location.search).match(/ngay[-=](\d{2})-(\d{2})-(\d{4})/);
        return m ? m[3] + '-' + m[2] + '-' + m[1] : '';
    })();
    function calRender(cal) {
        var ym = cal.getAttribute('data-ym'),
            r = cal.getAttribute('data-r') || '';
        var y = +ym.slice(0, 4),
            m = +ym.slice(5, 7);
        var today = cfg.today || '',
            min = cal.getAttribute('data-min') || '';
        var home = cal.getAttribute('data-home'),
            slugs = JSON.parse(cal.getAttribute('data-slugs') || '{}');
        function url(reg, slug) {
            return home + (reg ? 'xo-so-' + slugs[reg] : 'so-ket-qua') + '/?ngay=' + slug;
        }
        var lead = (new Date(Date.UTC(y, m - 1, 1)).getUTCDay() + 6) % 7;
        var days = new Date(Date.UTC(y, m, 0)).getUTCDate();
        var cells = [];
        for (var i = 0; i < lead; i++) {
            cells.push('<td></td>');
        }
        for (var d = 1; d <= days; d++) {
            var ds = y + '-' + pad(m) + '-' + pad(d),
                slug = pad(d) + '-' + pad(m) + '-' + y;
            if (ds > today || ds < min) {
                cells.push('<td class="skt-has-off"><span>' + d + '</span></td>');
                continue;
            }
            var cls = (ds === today ? ' skt-has-today' : '') + (ds === pageDate ? ' skt-has-cur' : '');
            var cell = '<a class="skt-almanac-cipher" href="' + url(r, slug) + '">' + d + '</a>';
            cells.push('<td' + (cls ? ' class="' + cls.trim() + '"' : '') + '>' + cell + '</td>');
        }
        while (cells.length % 7) {
            cells.push('<td></td>');
        }
        var rows = '';
        for (var k = 0; k < cells.length; k += 7) {
            rows += '<tr>' + cells.slice(k, k + 7).join('') + '</tr>';
        }
        cal.querySelector('[data-skt-cal-body]').innerHTML = rows;
        cal.querySelector('[data-skt-cal-title]').textContent = 'Tháng ' + pad(m) + '/' + y;
        var book = cal.querySelector('[data-skt-cal-book]');
        if (book) {
            book.href = home + 'so-ket-qua/' + (r && r !== 'mb' ? '?mien=' + r : '');
            book.textContent = 'Sổ kết quả ' + { mb: 'XSMB', mt: 'XSMT', mn: 'XSMN' }[r || 'mb'] + ' ›';
        }
        var navs = $$('.skt-almanac-menu', cal);
        navs[0].disabled = ym <= min.slice(0, 7);
        navs[1].disabled = ym >= today.slice(0, 7);
        $$('.skt-almanac-tabrow [data-r]', cal).forEach(function (b) {
            b.setAttribute('aria-pressed', b.getAttribute('data-r') === r ? 'true' : 'false');
        });
    }
    $$('[data-skt-cal]').forEach(function (cal) {
        var reg = location.pathname.match(/\/xo-so-(mien-bac|mien-trung|mien-nam)\//);
        if (reg) {
            cal.setAttribute('data-r', { 'mien-bac': 'mb', 'mien-trung': 'mt', 'mien-nam': 'mn' }[reg[1]]);
        }
        if (pageDate) {
            cal.setAttribute('data-ym', pageDate.slice(0, 7));
        }
        calRender(cal);
    });
    document.addEventListener('click', function (e) {
        var cal = e.target.closest('[data-skt-cal]');
        if (!cal) {
            return;
        }
        var tab = e.target.closest('.skt-almanac-tabrow [data-r]');
        if (tab) {
            cal.setAttribute('data-r', tab.getAttribute('data-r'));
            calRender(cal);
            return;
        }
        var nav = e.target.closest('.skt-almanac-menu');
        if (!nav || nav.disabled) {
            return;
        }
        var ym = cal.getAttribute('data-ym'),
            y = +ym.slice(0, 4),
            m = +ym.slice(5, 7) + +nav.getAttribute('data-step');
        if (m < 1) {
            m = 12;
            y--;
        } else if (m > 12) {
            m = 1;
            y++;
        }
        cal.setAttribute('data-ym', y + '-' + pad(m));
        calRender(cal);
    });

    function setPhase(region, phase) {
        $$('[data-skt-phase="' + region + '"]').forEach(function (el) {
            if (el.classList.contains('skt-has-' + phase)) {
                return;
            }
            el.classList.remove('skt-has-before', 'skt-has-live', 'skt-has-after');
            el.classList.add('skt-has-' + phase);
            if (phase === 'live') {
                el.innerHTML = '<i></i>Đang quay';
            }
            if (phase === 'after') {
                el.textContent = 'Đã có kết quả';
            }
        });
    }
    function tick() {
        var now = Date.now() / 1000;
        $$('[data-skt-countdown]').forEach(function (el) {
            var left = Math.round(parseInt(el.getAttribute('data-skt-countdown'), 10) - now);
            if (left <= 0) {
                var ph = el.closest('[data-skt-phase]');
                if (ph) {
                    setPhase(ph.getAttribute('data-skt-phase'), 'live');
                } else {
                    el.textContent = 'Đang quay';
                }
                return;
            }
            var h = Math.floor(left / 3600),
                m = Math.floor((left % 3600) / 60),
                s = left % 60;
            el.textContent = (h ? pad(h) + ':' : '') + pad(m) + ':' + pad(s);
        });
    }
    if (document.querySelector('[data-skt-countdown]')) {
        tick();
        setInterval(tick, 1000);
    }

    function boardUrl(board, date) {
        var single = board.getAttribute('data-single') || '';
        return (
            cfg.rest +
            'board?region=' +
            board.getAttribute('data-region') +
            '&date=' +
            (date || board.getAttribute('data-date')) +
            (single ? '&single=' + encodeURIComponent(single) : '') +
            '&loto=' +
            (board.getAttribute('data-loto') === '0' ? 0 : 1)
        );
    }
    function freshBoard(url) {
        return getJSON(url).then(function (data) {
            if (!data || !data.html) {
                return null;
            }
            var tpl = document.createElement('template');
            tpl.innerHTML = data.html.trim();
            return tpl.content.querySelector('.skt-ledger');
        });
    }
    function adopt(board, fresh) {
        fresh.id = board.id;
        if (board.getAttribute('data-latest')) {
            fresh.setAttribute('data-latest', '1');
        }
        var nav = board.querySelector('.skt-dayshift');
        if (nav && !fresh.querySelector('.skt-dayshift')) {
            fresh.appendChild(nav);
        }
        var wasZoom = board === zoomed;
        if (wasZoom) {
            fresh.classList.add('skt-has-zoom');
            fresh.style.setProperty('--z', board.style.getPropertyValue('--z'));
            $$('.skt-enlargebar', board).forEach(function (b) {
                fresh.appendChild(b);
            });
            zoomed = fresh;
        }
        board.replaceWith(fresh);
        applyDigits(fresh, digitMode(board));
        var loto = fresh.querySelector('.skt-couplets');
        if (loto && board.dataset.lt) {
            fresh.dataset.lt = board.dataset.lt;
            showLotoTab(loto, board.dataset.lt);
        }
        return fresh;
    }
    function refreshLoto(board) {
        if (board.getAttribute('data-loto') === '0' || board.hasAttribute('data-busy')) {
            return;
        }
        board.setAttribute('data-busy', '1');
        freshBoard(boardUrl(board))
            .then(function (fresh) {
                board.removeAttribute('data-busy');
                if (!fresh) {
                    return;
                }
                var a = board.querySelector('.skt-couplets'),
                    b = fresh.querySelector('.skt-couplets');
                if (a && b && !a.classList.contains('skt-couplets-sidepart')) {
                    a.replaceWith(b);
                    applyDigits(board, digitMode(board));
                    if (board.dataset.lt) {
                        showLotoTab(b, board.dataset.lt);
                    }
                } else if (b) {
                    var keep = $$('.skt-cipher.skt-has-new', board).map(function (n) {
                        return n.getAttribute('data-k');
                    });
                    var nb = adopt(board, fresh);
                    keep.forEach(function (k) {
                        var n = nb.querySelector('.skt-cipher[data-k="' + k + '"]');
                        if (n) {
                            n.classList.add('skt-has-new');
                        }
                    });
                }
            })
            .catch(function () {
                board.removeAttribute('data-busy');
            });
    }

    function fillBoard(board, r) {
        var changed = false,
            mode = digitMode(board);
        var first = Object.keys(r.ps)[0];
        $$('.skt-cipher[data-k]', board).forEach(function (el) {
            var k = el.getAttribute('data-k').split('|');
            var col = r.ps[k[0]] || (k[0] === 'mb' ? r.ps[first] : null);
            var n = col && col[k[1]] ? col[k[1]][+k[2]] || '' : '';
            if (!n || el.getAttribute('data-n') === n) {
                return;
            }
            el.className = 'skt-cipher skt-has-new';
            el.setAttribute('data-n', n);
            el.setAttribute('data-l', n.slice(-2));
            el.textContent = n;
            showNum(el, mode);
            changed = true;
        });
        if (changed) {
            refreshLoto(board);
        }
        if (r.complete) {
            board.setAttribute('data-complete', '1');
            $$('.skt-standing', board).forEach(function (s) {
                s.remove();
            });
        } else if (changed) {
            var title = board.querySelector('.skt-ledger-title');
            if (title && !title.querySelector('.skt-standing-airing')) {
                $$('.skt-standing', title).forEach(function (s) {
                    s.remove();
                });
                title.insertAdjacentHTML('beforeend', '<span class="skt-standing skt-standing-airing"><i></i>Đang quay</span>');
            }
        }
    }
    function swapBoard(board) {
        board.setAttribute('data-swapping', '1');
        return freshBoard(boardUrl(board, cfg.today))
            .then(function (fresh) {
                board.removeAttribute('data-swapping');
                if (fresh) {
                    adopt(board, fresh);
                }
            })
            .catch(function () {
                board.removeAttribute('data-swapping');
            });
    }

    function inWindow(region) {
        var w = (cfg.windows || {})[region];
        if (!w) {
            return false;
        }
        var d = new Date(),
            now = ((d.getUTCHours() + 7) % 24) * 60 + d.getUTCMinutes();
        var hm = function (s) {
            var p = s.split(':');
            return +p[0] * 60 + +p[1];
        };
        return now >= hm(w[0]) - 2 && now <= hm(w[1]) + 15;
    }
    function watched() {
        return $$('.skt-ledger[data-region]').filter(function (b) {
            if (b.closest('[data-skt-trial]')) {
                return false;
            }
            var today = b.getAttribute('data-date') === cfg.today;
            return (
                (today && b.getAttribute('data-complete') === '0') || (!today && b.getAttribute('data-latest') === '1')
            );
        });
    }
    function reorderHome(order) {
        var box = document.querySelector('[data-skt-order]');
        if (!box || !order) {
            return;
        }
        var cur = $$(":scope > .skt-ledger[id^='skt-kq-']", box).map(function (b) {
            return b.id.slice(b.id.lastIndexOf('-') + 1);
        });
        if (
            cur.join() ===
            order
                .filter(function (r) {
                    return cur.indexOf(r) > -1;
                })
                .join()
        ) {
            return;
        }
        order.forEach(function (r) {
            var b = document.getElementById('skt-kq-' + r);
            if (b && b.parentNode === box) {
                box.appendChild(b);
            }
        });
        var nav = document.querySelector('.skt-whererow .skt-tabrow ul, .skt-whererow .skt-tabrow ol');
        if (nav) {
            order
                .slice()
                .reverse()
                .forEach(function (r) {
                    var a = nav.querySelector('a[href="#skt-kq-' + r + '"]');
                    if (a && a.closest('li')) {
                        nav.insertBefore(a.closest('li'), nav.firstChild);
                    }
                });
        }
    }
    function swapBoxes(oldSide, newSide) {
        if (!oldSide || !newSide) {
            return;
        }
        var a = $$(':scope > .skt-crate', oldSide),
            b = $$(':scope > .skt-crate', newSide);
        if (a.length !== b.length) {
            if (!oldSide.contains(document.activeElement)) {
                oldSide.replaceWith(newSide);
            }
            return;
        }
        a.forEach(function (box, i) {
            if (box.querySelector('form') || box.contains(document.activeElement) || box.innerHTML === b[i].innerHTML) {
                return;
            }
            box.replaceWith(b[i]);
        });
    }
    function refreshFrags(sig) {
        if (refreshFrags.busy) {
            return;
        }
        refreshFrags.busy = true;
        getJSON(cfg.rest + 'frag?s=' + sig)
            .then(function (data) {
                if (!data) {
                    return;
                }
                var tpl = document.createElement('template');
                tpl.innerHTML = (data.mq || '') + (data.sl || '') + (data.sr || '');
                var mq = document.querySelector('.skt-mq'),
                    nmq = tpl.content.querySelector('.skt-mq');
                if (
                    mq &&
                    nmq &&
                    mq.querySelector('.skt-mq-track').innerHTML !== nmq.querySelector('.skt-mq-track').innerHTML
                ) {
                    mq.replaceWith(nmq);
                }
                swapBoxes(document.querySelector('.skt-sidepart-l'), tpl.content.querySelector('.skt-sidepart-l'));
                swapBoxes(document.querySelector('.skt-sidepart-tier'), tpl.content.querySelector('.skt-sidepart-tier'));
                tick();
                evenSides();
                cfg.sig = data.sig;
            })
            .catch(function () {})
            .then(function () {
                refreshFrags.busy = false;
            });
    }
    var pending = true;
    function poll() {
        var boards = watched();
        var hasCountdown = !!document.querySelector('[data-skt-phase].skt-has-before, [data-skt-phase].skt-has-live');
        if (!boards.length && !hasCountdown && !pending && !document.querySelector('[data-skt-order]')) {
            return;
        }
        var hot = ['mb', 'mt', 'mn'].some(inWindow);
        var next = hot ? 5000 : 60000;
        if (document.hidden) {
            setTimeout(poll, next);
            return;
        }
        getJSON(cfg.rest + 'live', { cache: 'no-store' })
            .then(function (data) {
                if (!data) {
                    return;
                }
                pending = !!data.pending;
                Object.keys(data.phases || {}).forEach(function (r) {
                    setPhase(r, data.phases[r]);
                });
                reorderHome(data.order);
                if (data.sig && cfg.sig && data.sig !== cfg.sig) {
                    refreshFrags(data.sig);
                }
                var swaps = [];
                boards.forEach(function (b) {
                    var r = (data.regions || {})[b.getAttribute('data-region')];
                    if (!r) {
                        return;
                    }
                    if (r.d === b.getAttribute('data-date')) {
                        fillBoard(b, r);
                    } else if (
                        r.d === cfg.today &&
                        b.getAttribute('data-latest') === '1' &&
                        !b.hasAttribute('data-swapping') &&
                        !(
                            b.getAttribute('data-single') &&
                            r.complete &&
                            !(r.ps || {})[b.getAttribute('data-single')] &&
                            b.getAttribute('data-region') !== 'mb'
                        )
                    ) {
                        swaps.push(swapBoard(b));
                    }
                });
                return Promise.all(swaps);
            })
            .catch(function () {})
            .then(function () {
                setTimeout(poll, next);
            });
    }
    setTimeout(poll, 2000);

    function checkDraw(box) {
        var now = Date.now() / 1000;
        if (document.hidden || box.hasAttribute('data-busy') || +box.getAttribute('data-next') > now - 20) {
            return;
        }
        box.setAttribute('data-busy', '1');
        var full = box.hasAttribute('data-full');
        getJSON(cfg.rest + 'vl?game=' + box.getAttribute('data-skt-vl') + (full ? '&full=1' : ''))
            .then(function (data) {
                box.removeAttribute('data-busy');
                if (!data || !data.html || data.ky === box.getAttribute('data-ky')) {
                    return;
                }
                var tpl = document.createElement('template');
                tpl.innerHTML = data.html.trim();
                var fresh = tpl.content.firstElementChild;
                box.replaceWith(fresh);
                $$('.skt-droplet, .skt-digitset, .skt-has-hit', fresh).forEach(function (el) {
                    el.classList.add('skt-has-new');
                });
                var past = full && document.getElementById('skt-showall-vietlott');
                if (past && data.row) {
                    past.insertAdjacentHTML('afterbegin', data.row);
                }
                tick();
            })
            .catch(function () {
                box.removeAttribute('data-busy');
            });
    }
    if (document.querySelector('[data-skt-vl]')) {
        setInterval(function () {
            $$('[data-skt-vl]').forEach(checkDraw);
        }, 15000);
    }

    document.addEventListener('click', function (e) {
        var intro = e.target.closest('[data-skt-intro].skt-has-folded');
        if (!intro || !(e.target.closest('[data-skt-intro-more]') || e.target.closest('a[href^="#"]'))) {
            return;
        }
        intro.classList.remove('skt-has-folded');
        var b = intro.querySelector('[data-skt-intro-more]');
        if (b) {
            b.remove();
        }
    });

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-skt-more]');
        if (!btn || btn.disabled) {
            return;
        }
        var target = document.getElementById(btn.getAttribute('data-target'));
        if (!target) {
            return;
        }
        var busy = function (on) {
            btn.disabled = on;
            btn.classList.toggle('skt-has-loading', on);
        };
        busy(true);
        getJSON(btn.getAttribute('data-skt-more') + '&offset=' + btn.getAttribute('data-next'))
            .then(function (data) {
                busy(false);
                if (!data) {
                    return;
                }
                target.insertAdjacentHTML('beforeend', data.html || '');
                if (data.next) {
                    btn.setAttribute('data-next', data.next);
                } else {
                    btn.parentNode.remove();
                }
            })
            .catch(function () {
                busy(false);
            });
    });

    function syncPanels() {
        var h = location.hash.slice(1);
        $$('[data-skt-panels]').forEach(function (box) {
            var panels = $$('[data-skt-panel]', box);
            var key = panels.some(function (p) {
                return p.getAttribute('data-skt-panel') === h;
            })
                ? h
                : box.getAttribute('data-default');
            panels.forEach(function (p) {
                p.hidden = p.getAttribute('data-skt-panel') !== key;
                var src = p.getAttribute('data-skt-src');
                if (!p.hidden && src) {
                    p.setAttribute('data-skt-src', '');
                    getJSON(src)
                        .then(function (data) {
                            p.innerHTML =
                                data && data.html
                                    ? data.html
                                    : '<div class="skt-nothing"><p>Chưa có dữ liệu tháng này.</p></div>';
                        })
                        .catch(function () {
                            p.setAttribute('data-skt-src', src);
                            p.innerHTML = '<div class="skt-nothing"><p>Không tải được, vui lòng thử lại.</p></div>';
                        });
                }
            });
            $$('[data-skt-month]', box).forEach(function (sel) {
                sel.value = key;
            });
            $$('a[href^="#"]', box).forEach(function (a) {
                if (a.closest('[data-skt-panel]')) {
                    return;
                }
                if (a.getAttribute('href') === '#' + key) {
                    a.setAttribute('aria-current', 'page');
                } else {
                    a.removeAttribute('aria-current');
                }
            });
        });
    }
    document.addEventListener('change', function (e) {
        var sel = e.target.closest('[data-skt-month]');
        if (sel) {
            location.hash = sel.value;
        }
    });
    if (document.querySelector('[data-skt-panels]')) {
        syncPanels();
        window.addEventListener('hashchange', syncPanels);
    }

    document.addEventListener('submit', function (e) {
        var form = e.target.closest('.skt-slip');
        if (!form) {
            return;
        }
        var ve = (form.elements.ve.value || '').replace(/\D/g, '');
        if (ve.length < 5) {
            return;
        }
        e.preventDefault();
        var q = new URLSearchParams({ ve: ve });
        if (form.elements.dai && form.elements.dai.value !== 'auto') {
            q.set('dai', form.elements.dai.value);
        }
        if (form.elements.ngay && form.elements.ngay.value) {
            q.set('ngay', form.elements.ngay.value);
        }
        location.href = form.action + '?' + q.toString();
    });

    var ticket = jsonData('skt-ticket-data');
    if (ticket) {
        var t = String(ticket);
        $$('.skt-cipher[data-n]').forEach(function (el) {
            var n = el.getAttribute('data-n');
            if (n.length >= 2 && t.slice(-n.length) === n) {
                el.classList.add('skt-has-hl');
            }
        });
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('[data-skt-print]')) {
            window.print();
        }
    });

    var dreamInput = document.querySelector('[data-skt-dream]');
    if (dreamInput) {
        var fold = function (t) {
            return t
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd');
        };
        var items = $$('[data-skt-dream-item]').map(function (el) {
            return { el: el, q: fold(el.getAttribute('data-q')) };
        });
        var count = document.querySelector('[data-skt-dream-count]');
        var none = document.querySelector('[data-skt-dream-none]');
        dreamInput.addEventListener('input', function () {
            var q = fold(dreamInput.value.trim()),
                shown = 0;
            items.forEach(function (it) {
                var hit =
                    !q ||
                    it.q.indexOf(q) !== -1 ||
                    (/^\d+$/.test(q) && (' ' + it.q + ' ').indexOf(' ' + (q.length === 1 ? '0' + q : q) + ' ') !== -1);
                it.el.hidden = !hit;
                if (hit && it.el.tagName === 'TR') {
                    shown++;
                }
            });
            $$('[data-skt-dream-group]').forEach(function (g) {
                g.hidden = !g.querySelector('[data-skt-dream-item]:not([hidden])');
            });
            if (count) {
                count.textContent = q
                    ? shown + ' kết quả'
                    : items.filter(function (i) {
                          return i.el.tagName === 'TR';
                      }).length + ' giấc mơ';
            }
            if (none) {
                none.hidden = shown > 0 || !q;
            }
        });
    }

    var tip = null,
        tipFor = null;
    function hideTip() {
        if (tip) {
            tip.hidden = true;
        }
        tipFor = null;
    }
    function showTip(btn) {
        if (!tip) {
            tip = document.createElement('div');
            tip.className = 'skt-hintbox';
            tip.setAttribute('role', 'tooltip');
            document.body.appendChild(tip);
        }
        tip.textContent = btn.getAttribute('data-skt-tip');
        tip.hidden = false;
        tipFor = btn;
        var r = btn.getBoundingClientRect(),
            w = tip.offsetWidth,
            h = tip.offsetHeight;
        var x = Math.max(8, Math.min(r.left + r.width / 2 - w / 2, document.documentElement.clientWidth - w - 8));
        var below = r.top - h - 10 < 0;
        tip.classList.toggle('skt-has-below', below);
        tip.style.left = x + window.scrollX + 'px';
        tip.style.top = (below ? r.bottom + 10 : r.top - h - 10) + window.scrollY + 'px';
        tip.style.setProperty('--ax', r.left + r.width / 2 - x + 'px');
    }
    function tipOf(e) {
        return e.target.closest && e.target.closest('[data-skt-tip]');
    }
    document.addEventListener('mouseover', function (e) {
        var b = tipOf(e);
        if (b) {
            showTip(b);
        }
    });
    document.addEventListener('mouseout', function (e) {
        var b = tipOf(e);
        if (b && !b.contains(e.relatedTarget)) {
            hideTip();
        }
    });
    document.addEventListener('focusin', function (e) {
        var b = tipOf(e);
        if (b) {
            showTip(b);
        }
    });
    document.addEventListener('focusout', function (e) {
        if (tipOf(e)) {
            hideTip();
        }
    });
    document.addEventListener('click', function (e) {
        var b = tipOf(e);
        if (b) {
            if (tipFor === b && !tip.hidden && e.pointerType !== 'mouse') {
                hideTip();
            } else {
                showTip(b);
            }
        } else {
            hideTip();
        }
    });
    window.addEventListener('scroll', hideTip, { passive: true });

    var trial = document.querySelector('[data-skt-trial]');
    if (trial) {
        var go = trial.querySelector('[data-skt-trial-go]');
        var region = trial.getAttribute('data-region');
        var names = JSON.parse(trial.getAttribute('data-names') || '{}');
        var where = { mb: 'miền Bắc', mt: 'miền Trung', mn: 'miền Nam' }[region];
        var rand = function (d) {
            var n = '';
            for (var j = 0; j < d; j++) {
                n += Math.floor(Math.random() * 10);
            }
            return n;
        };
        var loCell = function (items, sp, st) {
            if (!items.length) {
                return '<span class="skt-couple skt-couple-vacant">–</span>';
            }
            return items
                .map(function (l) {
                    var is = !st.done && l === sp;
                    st.done = st.done || is;
                    return '<span class="skt-couple' + (is ? ' skt-couple-db' : '') + '" data-l="' + l + '">' + l + '</span>';
                })
                .join('<span class="skt-couple-sep">, </span>');
        };
        var renderLoto = function (board) {
            var cols = {},
                order = Object.keys(names);
            order.forEach(function (c) {
                cols[c] = { lo: [], sp: '' };
            });
            $$('.skt-cipher[data-n]', board).forEach(function (n) {
                var k = n.getAttribute('data-k').split('|'),
                    c = region === 'mb' ? order[0] : k[0];
                if (!cols[c]) {
                    return;
                }
                var l = n.getAttribute('data-l');
                cols[c].lo.push(l);
                if (k[1] === 'db') {
                    cols[c].sp = l;
                }
            });
            order.forEach(function (c) {
                cols[c].lo.sort();
            });
            var group = function (c, pos, i) {
                return cols[c].lo.filter(function (l) {
                    return +l[pos] === i;
                });
            };
            var html = '';
            if (region === 'mb') {
                var c0 = order[0];
                var side = function (pos, label) {
                    var st = {},
                        h =
                            '<div class="skt-pairgrid-c"><div class="skt-pairgrid-hdg">' +
                            label +
                            ' lô tô ' +
                            esc(names[c0] || '') +
                            '</div>';
                    for (var i = 0; i < 10; i++) {
                        h +=
                            '<div class="skt-pairgrid-tier"><b>' +
                            i +
                            '</b><span>' +
                            loCell(group(c0, pos, i), cols[c0].sp, st) +
                            '</span></div>';
                    }
                    return h + '</div>';
                };
                html =
                    '<div class="skt-couplets skt-couplets-unfold"><div class="skt-pairgrid skt-pairgrid-2">' +
                    side(0, 'Đầu') +
                    side(1, 'Đuôi') +
                    '</div></div>';
            } else {
                var cur = board.dataset.lt || 'dau';
                html =
                    '<div class="skt-couplets"><div class="skt-couplets-rod"><div class="skt-tailnav" role="tablist"><button type="button" role="tab" data-skt-lt="dau" aria-selected="' +
                    (cur === 'dau') +
                    '">Đầu lô tô ' +
                    where +
                    '</button><button type="button" role="tab" data-skt-lt="duoi" aria-selected="' +
                    (cur === 'duoi') +
                    '">Đuôi lô tô ' +
                    where +
                    '</button></div></div>';
                [0, 1].forEach(function (pos) {
                    var key = pos ? 'duoi' : 'dau',
                        sts = {};
                    html +=
                        '<div class="skt-roll" data-lt="' +
                        key +
                        '" role="tabpanel"' +
                        (key !== cur ? ' hidden' : '') +
                        '><table class="skt-tailtab skt-tailtab-multi"><colgroup><col class="skt-pillar-p">' +
                        order
                            .map(function () {
                                return '<col>';
                            })
                            .join('') +
                        '</colgroup><thead><tr><th scope="col">' +
                        (pos ? 'Đuôi' : 'Đầu') +
                        '</th>' +
                        order
                            .map(function (c) {
                                return '<th scope="col">' + esc(names[c] || c) + '</th>';
                            })
                            .join('') +
                        '</tr></thead><tbody>';
                    for (var i = 0; i < 10; i++) {
                        html +=
                            '<tr><th scope="row">' +
                            i +
                            '</th>' +
                            order
                                .map(function (c) {
                                    sts[c] = sts[c] || {};
                                    return '<td>' + loCell(group(c, pos, i), cols[c].sp, sts[c]) + '</td>';
                                })
                                .join('') +
                            '</tr>';
                    }
                    html += '</tbody></table></div>';
                });
                html += '</div>';
            }
            var old = board.querySelector('.skt-couplets');
            if (old) {
                old.outerHTML = html;
            } else {
                board.insertAdjacentHTML('beforeend', html);
            }
        };
        var run = function () {
            var board = trial.querySelector('.skt-ledger');
            var slots = $$('.skt-cipher-pending[data-k]', board);
            if (region === 'mb') {
                slots = slots
                    .filter(function (x) {
                        return x.getAttribute('data-k').indexOf('|db|') === -1;
                    })
                    .concat(
                        slots.filter(function (x) {
                            return x.getAttribute('data-k').indexOf('|db|') !== -1;
                        })
                    );
            }
            trial.classList.add('skt-has-running');
            go.disabled = true;
            go.setAttribute('aria-label', 'Đang quay');
            renderLoto(board);
            var i = 0;
            (function next() {
                if (i >= slots.length) {
                    trial.classList.remove('skt-has-running');
                    trial.classList.add('skt-has-done');
                    go.disabled = false;
                    go.setAttribute('aria-label', 'Quay lại');
                    go.title = 'Đã quay xong ' + slots.length + ' số · kết quả ngẫu nhiên, chỉ để tham khảo';
                    var label = go.querySelector('span');
                    if (label) {
                        label.textContent = 'Quay lại';
                    }
                    return;
                }
                var el = slots[i++],
                    d = parseInt(el.style.getPropertyValue('--d'), 10) || 2,
                    n = rand(d);
                var span = document.createElement('span');
                span.className = 'skt-cipher skt-has-rolling';
                span.setAttribute('data-k', el.getAttribute('data-k'));
                span.textContent = rand(d);
                el.replaceWith(span);
                var t = 0,
                    iv = setInterval(function () {
                        if (++t > 6) {
                            clearInterval(iv);
                            span.className = 'skt-cipher skt-has-new';
                            span.setAttribute('data-n', n);
                            span.setAttribute('data-l', n.slice(-2));
                            showNum(span, digitMode(board));
                            renderLoto(board);
                            setTimeout(next, 120);
                            return;
                        }
                        span.textContent = rand(d);
                    }, 55);
            })();
        };
        go.addEventListener('click', function () {
            if (trial.classList.contains('skt-has-done')) {
                location.hash = 'quay';
                location.reload();
                return;
            }
            run();
        });
        if (location.hash === '#quay') {
            run();
        }
    }
})();
