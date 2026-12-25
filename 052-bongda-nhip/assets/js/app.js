(function () {
    'use strict';

    var cfg = (function () {
        var data = document.getElementById('bznh-cfg-data');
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
    var reduceMotion = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

    var toggles = $$('.bznh-navlist-swapbtn');
    var rail = $('#bznh-bench');
    if (toggles.length && rail) {
        var root = document.documentElement;
        var opener = null;
        var setOpen = function (open) {
            root.classList.toggle('bznh-bench-shown', open);
            root.classList.toggle('bznh-blocked', open);
            toggles.forEach(function (t) {
                t.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        };
        var closeRail = function () {
            if (!root.classList.contains('bznh-bench-shown')) {
                return;
            }
            setOpen(false);
            if (opener) {
                opener.focus();
            }
        };
        toggles.forEach(function (t) {
            t.addEventListener('click', function () {
                opener = t;
                setOpen(true);
                var first = $('.bznh-bench-closing', rail);
                if (first) {
                    first.focus();
                }
            });
        });
        $$('[data-drawer-close]').forEach(function (el) {
            el.addEventListener('click', closeRail);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeRail();
            }
        });
        matchMedia('(min-width: 1100px)').addEventListener('change', function (m) {
            if (m.matches) {
                setOpen(false);
            }
        });
    }

    $$('[data-theme-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var root = document.documentElement;
            var dark = root.dataset.theme
                ? root.dataset.theme === 'dark'
                : matchMedia('(prefers-color-scheme: dark)').matches;
            root.dataset.theme = dark ? 'light' : 'dark';
            try {
                localStorage.setItem('bznh-theme', root.dataset.theme);
            } catch (e) {}
        });
    });

    $$('[data-tabs]').forEach(function (box) {
        var tabs = $$('[role="tab"]', box).filter(function (t) {
            return t.closest('[data-tabs]') === box && !t.disabled;
        });
        function select(tab, focus) {
            tabs.forEach(function (t) {
                var on = t === tab;
                t.setAttribute('aria-selected', on ? 'true' : 'false');
                t.tabIndex = on ? 0 : -1;
                var panel = document.getElementById(t.getAttribute('aria-controls'));
                if (panel) {
                    panel.hidden = !on;
                }
            });
            var label = $('[data-side-league]', box.closest('.bznh-section') || box);
            if (label && tab.title) {
                label.textContent = tab.title;
            }
            if (focus) {
                tab.focus();
            }
        }
        tabs.forEach(function (tab, i) {
            tab.addEventListener('click', function () {
                select(tab);
                if (box.classList.contains('bznh-section') && !box.closest('.bznh-leaguepane') && history.replaceState) {
                    history.replaceState(null, '', '#' + tab.getAttribute('aria-controls'));
                }
            });
            tab.addEventListener('keydown', function (e) {
                var next = e.key === 'ArrowRight' ? i + 1 : e.key === 'ArrowLeft' ? i - 1 : null;
                if (next !== null) {
                    e.preventDefault();
                    select(tabs[(next + tabs.length) % tabs.length], true);
                }
            });
        });
        var hash = location.hash.slice(1);
        var fromHash =
            hash &&
            tabs.filter(function (t) {
                return t.getAttribute('aria-controls') === hash;
            })[0];
        if (fromHash) {
            select(fromHash);
        }
    });

    $$('.bznh-ovals').forEach(function (bar) {
        var on = $('.bznh-when-active, [aria-current]', bar);
        if (on && on.offsetLeft + on.offsetWidth > bar.clientWidth) {
            bar.scrollLeft = on.offsetLeft - 16;
        }
    });

    function pressChip(group, chip) {
        $$('.bznh-tablet', group).forEach(function (c) {
            c.setAttribute('aria-pressed', c === chip ? 'true' : 'false');
            c.classList.toggle('bznh-when-active', c === chip);
        });
    }

    (function () {
        var input = $('[data-suggest]');
        var box = input && $('#bznh-relatedbox');
        if (!box || !cfg.api) {
            return;
        }
        var timer = 0,
            last = '',
            ctrl = null;
        var cache = {};
        function show(html) {
            box.innerHTML = html;
            box.hidden = !html;
            input.setAttribute('aria-expanded', html ? 'true' : 'false');
            box.classList.remove('bznh-when-right');
            box.classList.toggle(
                'bznh-when-right',
                box.getBoundingClientRect().right > document.documentElement.clientWidth
            );
        }
        function run() {
            var q = input.value.trim();
            if (q.length < 2) {
                last = q;
                show('');
                return;
            }
            if (q === last) {
                return;
            }
            last = q;
            if (cache[q] !== undefined) {
                show(cache[q]);
                return;
            }
            if (ctrl) {
                ctrl.abort();
            }
            ctrl = window.AbortController ? new AbortController() : null;
            box.classList.add('bznh-when-loading');
            fetch(cfg.api + 'search?q=' + encodeURIComponent(q), ctrl ? { signal: ctrl.signal } : {})
                .then(function (r) {
                    return r.ok ? r.json() : { html: '' };
                })
                .then(function (j) {
                    cache[q] = j.html || '';
                    if (input.value.trim() === q) {
                        show(cache[q]);
                    }
                })
                .catch(function () {})
                .then(function () {
                    box.classList.remove('bznh-when-loading');
                });
        }
        input.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(run, 220);
        });
        input.addEventListener('focus', function () {
            if (box.innerHTML && input.value.trim().length >= 2) {
                show(box.innerHTML);
            }
        });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                show('');
                input.blur();
            }
        });
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.bznh-hunt')) {
                box.hidden = true;
                input.setAttribute('aria-expanded', 'false');
            }
        });
    })();

    function rowsOf(box, sel) {
        var rows = $$(sel, box);
        $$('template[data-more]', box).forEach(function (t) {
            rows = rows.concat($$(sel, t.content));
        });
        return rows;
    }
    function expandMore(box) {
        $$('template[data-more]', box).forEach(function (t) {
            var bar = t.nextElementSibling;
            $$('.bznh-cluster', t.content).forEach(function (g) {
                g.classList.add('bznh-when-new');
            });
            t.replaceWith(t.content);
            if (bar && bar.classList.contains('bznh-further')) {
                bar.remove();
            }
        });
    }
    function loadMore(btn) {
        var bar = btn.closest('.bznh-further');
        if (btn.getAttribute('aria-busy') === 'true') {
            return;
        }
        btn.setAttribute('aria-busy', 'true');
        fetch(btn.dataset.moreUrl, { credentials: 'omit' })
            .then(function (r) {
                return r.ok ? r.json() : Promise.reject(r.status);
            })
            .then(function (res) {
                var t = document.createElement('template');
                t.innerHTML = res && res.html ? res.html : '';
                $$('.bznh-cluster', t.content).forEach(function (g) {
                    g.classList.add('bznh-when-new');
                });
                bar.replaceWith(t.content);
            })
            .catch(function () {
                btn.setAttribute('aria-busy', 'false');
            });
    }
    document.addEventListener('click', function (e) {
        var btn = e.target.closest && e.target.closest('[data-more-btn]');
        if (!btn) {
            return;
        }
        if (btn.dataset.moreUrl) {
            loadMore(btn);
        } else {
            expandMore(btn.closest('.bznh-further').parentNode);
        }
    });

    function applyFilter(box) {
        var active = $('[data-filter][aria-pressed="true"]', box);
        var key = active ? active.dataset.filter : 'all';
        if (key !== 'all') {
            expandMore(box);
        }
        $$('.bznh-gamebox', box).forEach(function (row) {
            var s = row.dataset.state;
            var show =
                key === 'all' ||
                (key === 'live' && (s === 'live' || s === 'ht')) ||
                (key === 'ns' && s === 'ns') ||
                (key === 'done' && (s === 'done' || s === 'off')) ||
                (key === 'hot' && row.hasAttribute('data-hot'));
            row.classList.toggle('bznh-when-hidden', !show);
        });
        $$('[data-group]', box).forEach(function (g) {
            g.classList.toggle('bznh-when-hidden', !$('.bznh-gamebox:not(.bznh-when-hidden)', g));
        });
    }
    document.addEventListener('click', function (e) {
        var chip = e.target.closest && e.target.closest('[data-filter]');
        var box = chip && chip.closest('[data-filterable]');
        if (!box || chip.disabled) {
            return;
        }
        pressChip(chip.parentNode, chip);
        applyFilter(box);
    });

    var dayNav = $('[data-day-nav]');
    if (dayNav && window.fetch) {
        var dayHead = $('[data-day-title]');
        var baseHead = dayHead ? dayHead.textContent : '';
        var loading = null;
        var showDay = function (item) {
            var ymd = item.dataset.day;
            var card = $('[data-day-card]');
            if (!card || card.dataset.dayCard === ymd || loading === ymd) {
                return;
            }
            loading = ymd;
            $$('[data-day]', dayNav).forEach(function (b) {
                var on = b === item;
                b.classList.toggle('bznh-when-active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
            card.classList.add('bznh-when-loading');
            fetch(cfg.api + 'day?v=' + dayNav.dataset.dayNav + '&d=' + ymd, { credentials: 'omit' })
                .then(function (res) {
                    if (!res.ok) {
                        throw new Error(res.status);
                    }
                    return res.json();
                })
                .then(function (data) {
                    if (loading !== ymd) {
                        return;
                    }
                    var tpl = document.createElement('template');
                    tpl.innerHTML = data.html;
                    $('[data-day-card]').replaceWith(tpl.content.firstElementChild);
                    if (dayHead) {
                        dayHead.textContent = ymd === dayNav.dataset.default ? baseHead : data.h1;
                    }
                })
                .catch(function () {
                    card.classList.remove('bznh-when-loading');
                })
                .finally(function () {
                    if (loading === ymd) {
                        loading = null;
                    }
                });
        };
        dayNav.addEventListener('click', function (e) {
            var item = e.target.closest('[data-day]');
            if (item) {
                showDay(item);
            }
        });
    }

    function recount(box) {
        var rows = rowsOf(box, '.bznh-gamebox');
        var n = { all: rows.length, live: 0, ns: 0, done: 0, hot: 0 };
        rows.forEach(function (r) {
            var s = r.dataset.state;
            var k = s === 'ht' ? 'live' : s === 'off' ? 'done' : s;
            if (k in n) {
                n[k] += 1;
            }
            if (r.hasAttribute('data-hot')) {
                n.hot += 1;
            }
        });
        Object.keys(n).forEach(function (k) {
            var el = $('[data-count="' + k + '"]', box);
            if (!el) {
                return;
            }
            el.textContent = n[k];
            var chip = el.closest('[data-filter]');
            if (chip && k !== 'all') {
                chip.disabled = n[k] === 0;
                if (chip.disabled && chip.getAttribute('aria-pressed') === 'true') {
                    pressChip(chip.parentNode, $('[data-filter="all"]', box));
                }
            }
        });
        $$('[data-count-live]').forEach(function (el) {
            el.textContent = n.live;
        });
    }

    var fold = function (s) {
        return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/g, 'd');
    };
    $$('[data-directory]').forEach(function (dir) {
        var input = $('[data-directory-search]', dir);
        var none = $('.bznh-countries-zero', dir);
        if (!input) {
            return;
        }
        var timer;
        input.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(function () {
                var q = fold(input.value.trim());
                var any = false;
                $$('[data-directory-group]', dir).forEach(function (group) {
                    var country = fold($('summary span', group).textContent);
                    var hits = 0;
                    $$('li', group).forEach(function (li) {
                        var ok = !q || country.indexOf(q) !== -1 || li.dataset.search.indexOf(q) !== -1;
                        li.hidden = !ok;
                        hits += ok ? 1 : 0;
                    });
                    group.hidden = hits === 0;
                    group.open = !!q && hits > 0;
                    any = any || hits > 0;
                });
                if (none) {
                    none.hidden = any;
                }
            }, 120);
        });
        var pop = $('[data-cpop]', dir);
        if (!pop || typeof pop.showModal !== 'function') {
            return;
        }
        dir.addEventListener('click', function (e) {
            var sum = e.target.closest('summary');
            if (!sum || input.value.trim()) {
                return;
            }
            e.preventDefault();
            var group = sum.parentNode;
            var flag = $('.bznh-media', sum);
            var items = $$('li', group);
            $('[data-cpop-flag]', pop).replaceChildren(flag ? flag.cloneNode(true) : '');
            $('[data-cpop-title]', pop).textContent = $('span', sum).textContent;
            $('[data-cpop-count]', pop).textContent = items.length + ' giải đấu';
            $('[data-cpop-list]', pop).replaceChildren.apply(
                $('[data-cpop-list]', pop),
                items.map(function (li) {
                    var c = li.cloneNode(true);
                    c.hidden = false;
                    return c;
                })
            );
            pop.showModal();
            $('[data-cpop-list]', pop).scrollTop = 0;
        });
        pop.addEventListener('click', function (e) {
            if (e.target === pop || e.target.closest('[data-cpop-close]')) {
                pop.close();
            }
        });
    });

    $$('[data-autosubmit]').forEach(function (sel) {
        sel.addEventListener('change', function () {
            sel.form.submit();
        });
    });
    $$('[data-navigate]').forEach(function (sel) {
        sel.addEventListener('change', function () {
            location.href = sel.value + (sel.value.indexOf('#') < 0 && $('[data-hash-tabs]') ? location.hash : '');
        });
    });

    var hashTabs = $('[data-hash-tabs]');
    if (hashTabs) {
        var markTab = function (scroll) {
            var id = location.hash.slice(1);
            var panel = id && document.getElementById(id);
            if (!panel || !panel.classList.contains('bznh-leaguepane')) {
                id = 'tong-quan';
                panel = null;
            }
            $$('a', hashTabs).forEach(function (a) {
                if (a.getAttribute('href') === '#' + id) {
                    a.setAttribute('aria-current', 'page');
                } else {
                    a.removeAttribute('aria-current');
                }
            });
            if (scroll && panel) {
                var top = hashTabs.getBoundingClientRect().top + window.pageYOffset - 120;
                window.scrollTo({
                    top: Math.max(0, top),
                    behavior: reduceMotion || scroll === 'now' ? 'auto' : 'smooth',
                });
            }
        };
        window.addEventListener('hashchange', function () {
            markTab(true);
        });
        markTab(false);
        if (location.hash) {
            window.addEventListener('load', function () {
                markTab('now');
            });
        }
    }

    function bindRound(box) {
        function load(r) {
            box.classList.add('bznh-when-loading');
            var q = 'lg=' + box.dataset.lg + '&mua=' + box.dataset.mua + '&k=' + box.dataset.round + '&r=' + r;
            fetch(cfg.api + 'round?' + q, { credentials: 'omit' })
                .then(function (res) {
                    if (!res.ok) {
                        throw new Error(res.status);
                    }
                    return res.json();
                })
                .then(function (data) {
                    var tpl = document.createElement('template');
                    tpl.innerHTML = data.html;
                    var fresh = tpl.content.firstElementChild;
                    box.replaceWith(fresh);
                    bindRound(fresh);
                    var pick = $('[data-round-pick]', fresh);
                    if (pick) {
                        pick.focus();
                    }
                })
                .catch(function () {
                    box.classList.remove('bznh-when-loading');
                });
        }
        var pick = $('[data-round-pick]', box);
        if (pick) {
            pick.addEventListener('change', function () {
                load(pick.value);
            });
        }
        $$('[data-round-go]', box).forEach(function (b) {
            b.addEventListener('click', function () {
                load(b.dataset.roundGo);
            });
        });
    }
    $$('[data-round]').forEach(bindRound);

    $$('[data-slider]').forEach(function (slider) {
        var viewport = $('.bznh-runner-viewport', slider);
        var track = $('.bznh-runner-track', slider);
        var dotsBox = $('.bznh-runner-dots', slider);
        var slides = $$('.bznh-topcard', track);
        var page = 0;
        var pages = 1;
        var timer = null;
        var paused = false;
        slider.classList.add('bznh-when-ready');

        function perView() {
            var w = viewport.clientWidth;
            return w >= 860 ? 3 : w >= 520 ? 2 : 1;
        }
        function render() {
            var per = perView();
            pages = Math.max(1, Math.ceil(slides.length / per));
            page = Math.min(page, pages - 1);
            slider.style.setProperty('--bznh-per', per);
            track.style.transform = 'translateX(' + -page * 100 + '%)';
            slider.classList.toggle('bznh-when-single', pages < 2);
            if (dotsBox.children.length !== pages) {
                dotsBox.innerHTML = '';
                for (var i = 0; i < pages; i++) {
                    var dot = document.createElement('button');
                    dot.type = 'button';
                    dot.setAttribute('role', 'tab');
                    dot.setAttribute('aria-label', 'Trang ' + (i + 1));
                    dot.dataset.page = i;
                    dotsBox.appendChild(dot);
                }
            }
            $$('button', dotsBox).forEach(function (d, i) {
                d.setAttribute('aria-selected', i === page ? 'true' : 'false');
            });
            slides.forEach(function (s, i) {
                var visible = Math.floor(i / per) === page;
                s.tabIndex = visible ? 0 : -1;
                s.setAttribute('aria-hidden', visible ? 'false' : 'true');
            });
        }
        function go(p) {
            page = (p + pages) % pages;
            render();
        }
        function play() {
            stop();
            if (!reduceMotion && pages > 1) {
                timer = setInterval(function () {
                    if (!paused && !document.hidden) {
                        go(page + 1);
                    }
                }, 5000);
            }
        }
        function stop() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        $$('[data-slide]', slider).forEach(function (b) {
            b.addEventListener('click', function () {
                go(page + Number(b.dataset.slide));
                play();
            });
        });
        dotsBox.addEventListener('click', function (e) {
            var d = e.target.closest('[data-page]');
            if (d) {
                go(Number(d.dataset.page));
                play();
            }
        });
        slider.addEventListener('mouseenter', function () {
            paused = true;
        });
        slider.addEventListener('mouseleave', function () {
            paused = false;
        });
        slider.addEventListener('focusin', function () {
            paused = true;
        });
        slider.addEventListener('focusout', function () {
            paused = false;
        });

        var startX = null;
        viewport.addEventListener(
            'touchstart',
            function (e) {
                startX = e.touches[0].clientX;
                paused = true;
            },
            { passive: true }
        );
        viewport.addEventListener('touchend', function (e) {
            if (startX === null) {
                return;
            }
            var dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 40) {
                go(page + (dx < 0 ? 1 : -1));
                play();
            }
            startX = null;
            paused = false;
        });

        var resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                render();
                play();
            }, 150);
        });
        render();
        play();
    });

    var player = $('[data-player]');
    if (player) {
        initPlayer(player);
    }

    function initPlayer(box) {
        var video = $('video', box);
        var poster = $('[data-play]', box);
        var msg = $('[data-player-msg]', box);
        var msgText = $('[data-player-msg-text]', box);
        var retryBtn = $('[data-player-retry]', box);
        var spinner = $('[data-player-spinner]', box);
        var unmuteBtn = $('[data-player-unmute]', box);
        var fsBtn = $('[data-player-fs]', box);
        var sourcesBox = $('[data-player-sources]', box);
        var list = $('[data-stream-list]');
        var sources = [];
        var index = 0;
        var hls = null;
        var hlsLoading = null;
        var netRetries = 0;
        var mediaRetries = 0;
        var failed = 0;
        var stallTimer = null;
        var retryTimer = null;
        var autoRetries = 0;
        var wanted = false;
        var session = 0;
        var loaded = 0;
        try {
            sources = JSON.parse(box.dataset.sources || '[]');
        } catch (e) {
            sources = [];
        }

        function say(text, retry) {
            msgText.textContent = text || '';
            retryBtn.hidden = !retry;
            msg.hidden = !text;
        }
        var spinTimer = null;
        function busy(on) {
            clearTimeout(spinTimer);
            if (!on) {
                spinner.hidden = true;
                return;
            }
            if (spinner.hidden) {
                spinTimer = setTimeout(function () {
                    spinner.hidden = false;
                }, 250);
            }
        }

        function loadHls() {
            if (window.Hls) {
                return Promise.resolve(window.Hls);
            }
            if (!hlsLoading) {
                hlsLoading = new Promise(function (resolve, reject) {
                    var s = document.createElement('script');
                    s.src = cfg.hls;
                    s.async = true;
                    s.addEventListener('load', function () {
                        resolve(window.Hls);
                    });
                    s.addEventListener('error', function () {
                        s.remove();
                        hlsLoading = null;
                        reject();
                    });
                    document.head.appendChild(s);
                });
            }
            return hlsLoading;
        }

        var mse = window.MediaSource || window.ManagedMediaSource;
        var native =
            !(mse && mse.isTypeSupported && mse.isTypeSupported('video/mp4; codecs="avc1.42E01E,mp4a.40.2"')) &&
            !!video.canPlayType('application/vnd.apple.mpegurl');

        function playNow() {
            video.play().catch(function () {
                video.muted = true;
                unmuteBtn.hidden = false;
                video.play().catch(function () {
                    busy(false);
                    if (poster) {
                        poster.hidden = false;
                    }
                });
            });
        }
        unmuteBtn.addEventListener('click', function () {
            video.muted = false;
            unmuteBtn.hidden = true;
            video.play().catch(function () {});
        });

        var bar = $('[data-player-bar]', box);
        var vol = $('[data-player-vol]', bar);
        var paint = function () {
            box.classList.toggle('bznh-when-paused', video.paused);
            box.classList.toggle('bznh-when-muted', video.muted || video.volume === 0);
            vol.value = video.muted ? 0 : video.volume;
            unmuteBtn.hidden = !video.muted || video.paused;
        };
        ['play', 'pause', 'volumechange'].forEach(function (ev) {
            video.addEventListener(ev, paint);
        });
        paint();
        var toggle = function () {
            if (!wanted) {
                start();
                return;
            }
            if (video.paused) {
                playNow();
            } else {
                video.pause();
            }
        };
        $('[data-player-toggle]', bar).addEventListener('click', toggle);
        $('[data-player-mute]', bar).addEventListener('click', function () {
            video.muted = !video.muted;
            if (!video.muted && video.volume === 0) {
                video.volume = 0.6;
            }
        });
        vol.addEventListener('input', function () {
            video.volume = Number(vol.value);
            video.muted = video.volume === 0;
        });
        $('[data-player-live]', bar).addEventListener('click', function () {
            if (wanted) {
                jumpToLive();
                if (video.paused) {
                    playNow();
                }
            } else {
                start();
            }
        });
        var idleTimer = null;
        var wake = function () {
            box.classList.remove('bznh-when-idle');
            clearTimeout(idleTimer);
            idleTimer = setTimeout(function () {
                if (!video.paused && !bar.contains(document.activeElement)) {
                    box.classList.add('bznh-when-idle');
                }
            }, 2500);
        };
        box.addEventListener('pointermove', wake);
        box.addEventListener('focusin', wake);
        video.addEventListener('pointerup', function (e) {
            if (e.pointerType === 'mouse') {
                toggle();
            }
            wake();
        });
        video.addEventListener('pause', wake);

        function fill(on) {
            box.classList.toggle('bznh-when-full', on);
            document.documentElement.classList.toggle('bznh-when-locked', on);
        }
        fsBtn.addEventListener('click', function () {
            if (document.fullscreenElement) {
                document.exitFullscreen();
                return;
            }
            if (box.classList.contains('bznh-when-full')) {
                fill(false);
                return;
            }
            if (box.requestFullscreen) {
                box.requestFullscreen().catch(function () {
                    fill(true);
                });
                return;
            }
            fill(true);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && box.classList.contains('bznh-when-full')) {
                fill(false);
            }
        });
        video.addEventListener('webkitbeginfullscreen', function () {
            video.webkitExitFullscreen();
            fill(true);
        });
        video.addEventListener('dblclick', function () {
            fsBtn.click();
        });

        function clearStall() {
            if (stallTimer) {
                clearTimeout(stallTimer);
                stallTimer = null;
            }
        }

        function teardown() {
            clearStall();
            clearTimeout(retryTimer);
            box.classList.remove('bznh-when-playing');
            if (hls) {
                hls.destroy();
                hls = null;
            }
            video.pause();
            video.removeAttribute('src');
            video.load();
        }

        function failover(reason) {
            failed += 1;
            if (failed < sources.length) {
                index = (index + 1) % sources.length;
                markSource();
                say('Đang chuyển sang nguồn ' + sources[index].n + '…');
                start(true);
                return;
            }
            teardown();
            if (autoRetries < 20) {
                autoRetries += 1;
                var wait = Math.min(30, 3 * autoRetries);
                busy(true);
                say('Tín hiệu chập chờn, tự kết nối lại sau ' + wait + ' giây…', true);
                retryTimer = setTimeout(function again() {
                    if (document.hidden) {
                        retryTimer = setTimeout(again, 2000);
                        return;
                    }
                    index = 0;
                    markSource();
                    start(false, true);
                }, wait * 1000);
                return;
            }
            busy(false);
            say(reason || 'Tín hiệu đang gián đoạn. Vui lòng thử lại sau ít phút.', true);
        }

        function start(keepFailures, auto) {
            var src = sources[index];
            if (!src) {
                return;
            }
            var my = ++session;
            wanted = true;
            teardown();
            if (!auto && !keepFailures) {
                autoRetries = 0;
            }
            if (!keepFailures) {
                failed = 0;
            }
            netRetries = 0;
            mediaRetries = 0;
            say('');
            busy(true);
            video.hidden = false;
            if (poster) {
                poster.hidden = true;
            }

            if (native) {
                video.src = src.u;
                playNow();
                return;
            }
            loadHls()
                .then(function (Hls) {
                    if (my !== session) {
                        return;
                    }
                    if (!Hls || !Hls.isSupported()) {
                        busy(false);
                        say('Trình duyệt không hỗ trợ phát trực tiếp.');
                        return;
                    }
                    hls = new Hls({
                        lowLatencyMode: false,
                        enableWorker: true,
                        startFragPrefetch: true,
                        capLevelToPlayerSize: true,
                        backBufferLength: 20,
                        maxBufferLength: 30,
                        liveSyncDurationCount: 1,
                        liveMaxLatencyDurationCount: 12,
                        nudgeMaxRetry: 10,
                        fragLoadPolicy: loadPolicy(12000, 45000),
                        playlistLoadPolicy: loadPolicy(10000, 20000),
                        manifestLoadPolicy: loadPolicy(10000, 20000),
                    });
                    hls.on(Hls.Events.MANIFEST_PARSED, playNow);
                    hls.on(Hls.Events.FRAG_BUFFERED, function () {
                        loaded += 1;
                    });
                    hls.on(Hls.Events.ERROR, function (e, data) {
                        if (!data || !data.fatal) {
                            return;
                        }
                        if (data.type === Hls.ErrorTypes.NETWORK_ERROR && netRetries < 4) {
                            netRetries += 1;
                            busy(true);
                            setTimeout(function () {
                                if (hls && my === session) {
                                    hls.startLoad();
                                }
                            }, 2000 * netRetries);
                        } else if (data.type === Hls.ErrorTypes.MEDIA_ERROR && mediaRetries < 2) {
                            mediaRetries += 1;
                            if (mediaRetries === 2) {
                                hls.swapAudioCodec();
                            }
                            hls.recoverMediaError();
                            resumeAfterBuffer();
                        } else {
                            failover();
                        }
                    });
                    hls.loadSource(src.u);
                    hls.attachMedia(video);
                })
                .catch(function () {
                    busy(false);
                    say('Không tải được trình phát. Kiểm tra kết nối mạng.', true);
                });
        }

        function loadPolicy(ttfb, total) {
            return {
                default: {
                    maxTimeToFirstByteMs: ttfb,
                    maxLoadTimeMs: total,
                    timeoutRetry: { maxNumRetry: 3, retryDelayMs: 0, maxRetryDelayMs: 0 },
                    errorRetry: { maxNumRetry: 6, retryDelayMs: 1000, maxRetryDelayMs: 8000 },
                },
            };
        }

        function resumeAfterBuffer() {
            if (!hls) {
                if (video.paused) {
                    playNow();
                }
                return;
            }
            var h = hls;
            h.once(window.Hls.Events.FRAG_BUFFERED, function () {
                if (h === hls && video.paused) {
                    playNow();
                }
            });
        }

        function jumpToLive() {
            var edge = hls
                ? hls.liveSyncPosition
                : video.seekable.length
                  ? video.seekable.end(video.seekable.length - 1) - 10
                  : 0;
            if (hls) {
                hls.startLoad(-1);
            }
            if (edge && edge > video.currentTime + 1) {
                video.currentTime = edge;
            }
            resumeAfterBuffer();
        }

        video.addEventListener('playing', function () {
            if (video.paused || (!video.getAttribute('src') && !hls)) {
                return;
            }
            clearStall();
            busy(false);
            say('');
            netRetries = 0;
            failed = 0;
            autoRetries = 0;
            box.classList.add('bznh-when-playing');
        });
        video.addEventListener('progress', function () {
            if (!hls) {
                loaded += 1;
            }
        });
        video.addEventListener('waiting', function () {
            busy(true);
            clearStall();
            var seen = loaded;
            stallTimer = setTimeout(function () {
                say('Đường truyền từ nguồn phát đang chậm, vui lòng chờ trong giây lát…');
                stallTimer = setTimeout(function check() {
                    if (loaded !== seen) {
                        seen = loaded;
                        stallTimer = setTimeout(check, 30000);
                        return;
                    }
                    say('Đang kết nối lại…');
                    start(true, true);
                }, 30000);
            }, 6000);
        });
        function revive() {
            if (wanted && !box.classList.contains('bznh-when-playing') && !document.hidden && sources.length) {
                start(false, true);
            }
        }
        window.addEventListener('online', revive);
        document.addEventListener('visibilitychange', function () {
            if (!msg.hidden && !retryBtn.hidden) {
                revive();
            }
        });
        video.addEventListener('error', function () {
            if (!hls && video.getAttribute('src')) {
                failover();
            }
        });

        function markSource() {
            $$('[data-source]', sourcesBox).forEach(function (b) {
                var on = Number(b.dataset.source) === index;
                b.classList.toggle('bznh-when-active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
        }

        function renderSources() {
            sourcesBox.innerHTML = '';
            if (!sources.length) {
                var none = document.createElement('button');
                none.type = 'button';
                none.className = 'bznh-tablet';
                none.disabled = true;
                none.textContent = 'Chưa có tín hiệu';
                sourcesBox.appendChild(none);
                return;
            }
            sources.forEach(function (s, i) {
                var b = document.createElement('button');
                b.type = 'button';
                b.className = 'bznh-tablet';
                b.dataset.source = i;
                b.textContent = s.n;
                sourcesBox.appendChild(b);
            });
            markSource();
        }

        sourcesBox.addEventListener('click', function (e) {
            var b = e.target.closest('[data-source]');
            if (!b) {
                return;
            }
            index = Number(b.dataset.source);
            markSource();
            start();
        });
        retryBtn.addEventListener('click', function () {
            start();
        });
        if (!native && sources.length) {
            (
                window.requestIdleCallback ||
                function (f) {
                    setTimeout(f, 300);
                }
            )(function () {
                loadHls().catch(function () {});
            });
        }
        var saveData = navigator.connection && navigator.connection.saveData;
        if (sources.length && !saveData && poster && !poster.disabled) {
            var autoStart = function () {
                if (document.hidden || wanted) {
                    return;
                }
                document.removeEventListener('visibilitychange', autoStart);
                video.muted = true;
                unmuteBtn.hidden = false;
                start();
            };
            document.addEventListener('visibilitychange', autoStart);
            autoStart();
        }

        var inView = true;
        var restTimer = null;
        var resting = false;
        var rest = function () {
            clearTimeout(restTimer);
            if (!hls) {
                return;
            }
            if (inView && !document.hidden) {
                if (resting) {
                    resting = false;
                    start(false, true);
                }
                return;
            }
            restTimer = setTimeout(function () {
                if (hls && video.muted && !video.paused) {
                    resting = true;
                    clearStall();
                    hls.stopLoad();
                    video.pause();
                }
            }, 15000);
        };
        document.addEventListener('visibilitychange', rest);
        if (window.IntersectionObserver) {
            new IntersectionObserver(function (entries) {
                inView = entries[0].isIntersecting;
                rest();
            }).observe(box);
        }
        if (poster) {
            poster.addEventListener('click', function () {
                start();
            });
        }

        function selectCard(card) {
            var data;
            try {
                data = JSON.parse(card.dataset.sources || '[]');
            } catch (e) {
                data = [];
            }
            if (!data.length) {
                return;
            }
            sources = data;
            index = 0;
            $$('.bznh-livebox', list).forEach(function (c) {
                c.classList.toggle('bznh-when-active', c === card);
                if (c === card) {
                    c.setAttribute('aria-current', 'page');
                } else {
                    c.removeAttribute('aria-current');
                }
            });
            box.dataset.sport = card.dataset.sport || '';
            var topH1 = $('[data-page-h1]');
            if (topH1) {
                topH1.textContent = 'Trực tiếp ' + card.dataset.title + ' — ' + card.dataset.league;
            }
            var h1 = $('[data-page-title]');
            if (h1) {
                h1.textContent = 'Trực tiếp ' + card.dataset.title;
            }
            document.title = 'Trực tiếp ' + card.dataset.title + ' — ' + card.dataset.league;
            renderSources();
            if (history.replaceState && card.href) {
                history.replaceState(null, '', card.href);
            }
            document.dispatchEvent(
                new CustomEvent('bznh:room', {
                    detail: {
                        room: 'live-' + (card.dataset.sport || 'football'),
                        label: ($('.bznh-livebox-summit span', card) || {}).textContent,
                    },
                })
            );
            start();
            var top = box.getBoundingClientRect().top;
            if (top < 0 || top > window.innerHeight * 0.5) {
                box.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
            }
        }
        if (list) {
            list.addEventListener('click', function (e) {
                var card = e.target.closest('.bznh-livebox');
                if (
                    !card ||
                    card.classList.contains('bznh-when-off') ||
                    e.metaKey ||
                    e.ctrlKey ||
                    e.shiftKey ||
                    e.button
                ) {
                    return;
                }
                if (box.dataset.wait) {
                    return;
                }
                e.preventDefault();
                selectCard(card);
            });
        }

        if (list && cfg.streams && window.fetch) {
            var lastList = '';
            var refreshList = function () {
                if (document.hidden) {
                    return;
                }
                fetch(
                    cfg.streams + (cfg.streams.indexOf('?') === -1 ? '?' : '&') + 't=' + Math.floor(Date.now() / 20000),
                    { credentials: 'omit' }
                )
                    .then(function (r) {
                        return r.ok ? r.json() : null;
                    })
                    .then(function (res) {
                        if (!res || typeof res.html !== 'string' || res.html === lastList) {
                            return;
                        }
                        lastList = res.html;
                        var active = $('.bznh-livebox.bznh-when-active', list);
                        var activeId = active && active.dataset.streamId;
                        list.innerHTML = res.html || '<div class="bznh-noneyet"><p>Chưa có trận nào đang phát.</p></div>';
                        var waited =
                            box.dataset.wait && $('.bznh-livebox[data-stream-id="' + box.dataset.wait + '"]', list);
                        if (waited && !waited.classList.contains('bznh-when-off')) {
                            location.replace(waited.href);
                            return;
                        }
                        var again = activeId && $('.bznh-livebox[data-stream-id="' + activeId + '"]', list);
                        if (again) {
                            again.classList.add('bznh-when-active');
                            try {
                                var fresh = JSON.parse(again.dataset.sources || '[]');
                                if (fresh.length) {
                                    sources = fresh;
                                    index = Math.min(index, fresh.length - 1);
                                }
                            } catch (e) {}
                        }
                        $$('[data-stream-count]').forEach(function (el) {
                            el.textContent = res.n;
                        });
                    })
                    .catch(function () {});
            };
            setTimeout(refreshList, 5000);
            setInterval(refreshList, 60000);
        }
    }

    $$('[data-sched]').forEach(function (scope) {
        var rows = $$('.bznh-howto-record', scope);
        var heads = $$('.bznh-howto-thisday', scope);
        var none = $('[data-sched-none]', scope);
        var total = $('[data-sched-total]', scope);
        scope.addEventListener('click', function (e) {
            var chip = e.target.closest('[data-sched-sport]');
            if (!chip || chip.disabled) {
                return;
            }
            var key = chip.dataset.schedSport;
            var shown = 0;
            var days = {};
            pressChip(chip.parentNode, chip);
            rows.forEach(function (li) {
                li.hidden = key !== 'all' && li.dataset.sport !== key;
                if (!li.hidden) {
                    shown += 1;
                    days[li.dataset.d] = true;
                }
            });
            heads.forEach(function (h) {
                h.hidden = !days[h.dataset.day];
            });
            if (none) {
                none.hidden = shown > 0;
            }
            if (total) {
                total.textContent = shown;
            }
        });
    });

    var liveScopes = function () {
        return $$('[data-live-date]');
    };
    if ((!liveScopes().length && !$('[data-day-nav]')) || !cfg.rest || !window.fetch) {
        return;
    }
    var busy = false;
    var timer = null;

    function scoreHtml(p) {
        return p.h === null || p.h === undefined ? null : '<b>' + p.h + '</b><i>-</i><b>' + p.a + '</b>';
    }

    function patch(map) {
        liveScopes().forEach(function (scope) {
            rowsOf(scope, '[data-mid]').forEach(function (row) {
                var p = map[row.dataset.mid];
                if (!p) {
                    return;
                }
                var scoreEl = $('[data-score]', row);
                var statusEl = $('[data-status]', row);
                var extraEl = $('[data-extra]', row);
                var html = scoreHtml(p);
                var goal = scoreEl && html && scoreEl.innerHTML !== html && row.dataset.state !== 'ns';
                if (scoreEl && html && scoreEl.innerHTML !== html) {
                    scoreEl.innerHTML = html;
                }
                if (statusEl && p.s !== 'ns' && statusEl.textContent !== p.l) {
                    statusEl.textContent = p.l;
                }
                if (extraEl && p.ht && (p.s === 'live' || p.s === 'done') && extraEl.textContent.indexOf('HT') === -1) {
                    extraEl.textContent = 'HT ' + p.ht + (extraEl.textContent ? ' · ' + extraEl.textContent : '');
                }
                if (row.dataset.state !== p.s) {
                    var target = row.classList.contains('bznh-resultbox-primary') ? row.closest('.bznh-resultbox') : row;
                    target.classList.remove('bznh-when-' + row.dataset.state);
                    target.classList.add('bznh-when-' + p.s);
                    row.dataset.state = p.s;
                }
                if (goal) {
                    row.classList.remove('bznh-when-flash');
                    void row.offsetWidth;
                    row.classList.add('bznh-when-flash');
                }
            });
            if (scope.hasAttribute('data-filterable')) {
                recount(scope);
                applyFilter(scope);
            }
        });
    }

    function due() {
        var soon = Date.now() / 1000 + 900;
        return liveScopes().some(function (scope) {
            return rowsOf(scope, '[data-mid]').some(function (row) {
                var s = row.dataset.state;
                return s === 'live' || s === 'ht' || (s === 'ns' && Number(row.dataset.ts) <= soon);
            });
        });
    }

    function poll() {
        if (busy || document.hidden || !due()) {
            return;
        }
        busy = true;
        var dates = liveScopes().reduce(function (acc, el) {
            if (acc.indexOf(el.dataset.liveDate) === -1) {
                acc.push(el.dataset.liveDate);
            }
            return acc;
        }, []);
        Promise.all(
            dates.map(function (d) {
                return fetch(
                    cfg.rest +
                        (cfg.rest.indexOf('?') === -1 ? '?' : '&') +
                        'd=' +
                        d +
                        '&t=' +
                        Math.floor(Date.now() / 15000),
                    { credentials: 'omit' }
                )
                    .then(function (r) {
                        return r.ok ? r.json() : null;
                    })
                    .catch(function () {
                        return null;
                    });
            })
        )
            .then(function (results) {
                var map = {};
                results.forEach(function (res) {
                    if (res && res.m) {
                        Object.keys(res.m).forEach(function (k) {
                            map[k] = res.m[k];
                        });
                    }
                });
                patch(map);
            })
            .finally(function () {
                busy = false;
            });
    }

    function startPolling() {
        stopPolling();
        timer = setInterval(poll, cfg.interval || 30000);
    }
    function stopPolling() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            stopPolling();
        } else {
            poll();
            startPolling();
        }
    });
    startPolling();
    setTimeout(poll, 3000);
})();
