(function () {
    'use strict';
    var cfgEl = document.getElementById('ckst-data');
    var CFG = cfgEl ? JSON.parse(cfgEl.textContent) : {};
    var API = CFG.api || 'https://api.383.im/football/';
    var MEDIA = CFG.media || 'https://img.383.im/';
    function media(kind, file) {
        var n = String(file || '').replace(/\.[a-z0-9]+$/i, '');
        return n ? MEDIA + kind + '/' + encodeURIComponent(n) + '.webp' : '';
    }
    var LIVE = ['1H', 'HT', '2H', 'ET', 'BT', 'P', 'LIVE', 'INT', 'SUSP'];
    var DONE = ['FT', 'AET', 'PEN'];
    var OFF = ['PST', 'CANC', 'ABD', 'AWD', 'WO'];
    var $ = function (s, r) {
        return (r || document).querySelector(s);
    };
    var $$ = function (s, r) {
        return Array.prototype.slice.call((r || document).querySelectorAll(s));
    };

    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function fold(s) {
        return String(s || '')
            .normalize('NFD')
            .replace(/[̀-ͯ]/g, '')
            .replace(/đ/g, 'd')
            .replace(/Đ/g, 'D')
            .toLowerCase();
    }
    function slug(s) {
        return fold(s)
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }
    function pad(n) {
        return (n < 10 ? '0' : '') + n;
    }
    function hasScore(m) {
        return m.gh !== '' && m.gh !== null && m.gh !== undefined;
    }
    function state(m) {
        return LIVE.indexOf(m.code) > -1
            ? 'live'
            : DONE.indexOf(m.code) > -1
              ? 'ft'
              : OFF.indexOf(m.code) > -1
                ? 'off'
                : 'ns';
    }
    function minute(m) {
        if (m.code === 'HT') return 'HT';
        if (m.el === '' || m.el == null) return 'LIVE';
        return m.el + (m.ex ? '+' + m.ex : '') + "'";
    }
    var ST = {
        HT: 'Nghỉ giữa hiệp',
        FT: 'Kết thúc',
        AET: 'Sau hiệp phụ',
        PEN: 'Sau luân lưu',
        PST: 'Hoãn',
        CANC: 'Huỷ',
        ABD: 'Bỏ dở',
        SUSP: 'Tạm dừng',
        INT: 'Gián đoạn',
        BT: 'Nghỉ',
        P: 'Luân lưu',
        AWD: 'Xử thắng',
        WO: 'Xử thắng',
    };
    var SHORT = {
        HT: 'HT',
        FT: 'KT',
        AET: 'KT',
        PEN: 'KT',
        SUSP: 'Dừng',
        INT: 'Dừng',
        PST: 'Hoãn',
        CANC: 'Huỷ',
        ABD: 'Huỷ',
        BT: 'Nghỉ',
        P: 'Pen',
    };
    function statusText(m, short) {
        if (short && SHORT[m.code]) return SHORT[m.code];
        if (state(m) === 'live' && ['HT', 'SUSP', 'INT', 'BT', 'P'].indexOf(m.code) < 0) return minute(m);
        return ST[m.code] || m.time;
    }
    function badge(m, short) {
        var s = state(m);
        if (s === 'live')
            return (
                '<span class="ckst-st ckst-st-live" data-st><i class="ckst-dot"></i><b>' +
                esc(statusText(m, short)) +
                '</b></span>'
            );
        return (
            '<span class="ckst-st ckst-st-' + s + '" data-st>' + esc(s === 'ns' ? m.time : statusText(m, short)) + '</span>'
        );
    }
    function urlMatch(m) {
        return (
            CFG.home +
            'truc-tiep-bong-da/' +
            [slug(m.league.slug || m.league.name), slug(m.home.name + ' vs ' + m.away.name)].filter(Boolean).join('-') +
            '-' +
            (m.id || m.eid) +
            '/'
        );
    }
    function img(src, alt, cls, size) {
        if (!src)
            return (
                '<span class="ckst-ph ckst-size-' + size + ' ' + cls + '">' + esc(String(alt || '?').charAt(0)) + '</span>'
            );
        return (
            '<img src="' +
            esc(src) +
            '" alt="' +
            esc(alt) +
            '" class="' +
            cls +
            '" width="' +
            size +
            '" height="' +
            size +
            '" loading="lazy" data-fb>'
        );
    }

    var cache = {};
    function getJSON(path, maxAge) {
        var c = cache[path];
        if (c && Date.now() - c.t < (maxAge || 20000)) return c.p;
        var p = fetch(API + path, { cache: 'no-store' }).then(function (r) {
            if (!r.ok) throw new Error(r.status);
            return r.json();
        });
        cache[path] = { t: Date.now(), p: p };
        p.catch(function () {
            delete cache[path];
        });
        return p;
    }
    function normalize(feed) {
        var out = [];
        if (!feed || !feed.matches || !feed.schema) return out;
        var S = feed.schema,
            z = function (sch, row) {
                var o = {};
                sch.forEach(function (k, i) {
                    o[k] = row ? row[i] : '';
                });
                return o;
            };
        var order = {};
        feed.matches.forEach(function (row) {
            var m = z(S.matches, row);
            var lg = z(S.leagues, feed.leagues[m.lg]);
            var h = z(S.teams, feed.teams[m.h]);
            var a = z(S.teams, feed.teams[m.a]);
            if (!(m.lg in order)) order[m.lg] = Object.keys(order).length;
            out.push({
                id: +m.id,
                ts: +m.ts,
                date: m.dt,
                time: m.tm,
                code: m.sts,
                el: m.el,
                ex: m.ex,
                gh: m.gh,
                ga: m.ga,
                hs: +m.hs,
                league: {
                    id: +m.lg,
                    name: CFG.leagues[m.lg] || lg.name_vi || lg.name || '',
                    slug: CFG.leagues[m.lg] ? lg.name : '',
                    country: lg.country_vi || '',
                    logo: media('leagues', lg.logo),
                    prio: order[m.lg],
                },
                home: { id: +m.h, name: CFG.teams[h.name] || h.name || 'Đội nhà', logo: media('teams', h.logo) },
                away: { id: +m.a, name: CFG.teams[a.name] || a.name || 'Đội khách', logo: media('teams', a.logo) },
            });
        });
        return out;
    }

    function ytFallback(t) {
        var fb = t.getAttribute('data-ytfb');
        if (!fb) return;
        t.removeAttribute('data-ytfb');
        t.removeAttribute('srcset');
        t.src = fb;
    }
    document.addEventListener(
        'load',
        function (e) {
            var t = e.target;
            if (t.tagName === 'IMG' && t.hasAttribute('data-ytfb') && t.naturalWidth > 0 && t.naturalWidth <= 120)
                ytFallback(t);
        },
        true
    );
    $$('img[data-ytfb]').forEach(function (t) {
        if (t.complete && t.naturalWidth > 0 && t.naturalWidth <= 120) ytFallback(t);
    });

    document.addEventListener(
        'error',
        function (e) {
            var t = e.target;
            if (t.tagName === 'IMG' && t.hasAttribute('data-ytfb')) {
                ytFallback(t);
                return;
            }
            if (t.tagName !== 'IMG' || !t.hasAttribute('data-fb')) return;
            var s = document.createElement('span');
            s.className = 'ckst-ph ckst-size-' + t.width + ' ' + t.className;
            s.textContent = (t.alt || '?').charAt(0);
            t.replaceWith(s);
        },
        true
    );

    $$('[data-tabs]').forEach(function (root) {
        var own = function (el) {
            return el.closest('[data-tabs]') === root;
        };
        var btns = $$('[data-tab]', root).filter(own);
        var panes = $$('[data-pane]', root).filter(own);
        btns.forEach(function (b) {
            b.addEventListener('click', function () {
                btns.forEach(function (x) {
                    x.classList.toggle('ckst-on', x === b);
                    x.setAttribute('aria-selected', x === b);
                });
                panes.forEach(function (p) {
                    p.hidden = p.getAttribute('data-pane') !== b.getAttribute('data-tab');
                });
            });
        });
    });

    document.addEventListener('input', function (e) {
        var inp = e.target.closest && e.target.closest('[data-filter]');
        if (!inp) return;
        var root = inp.closest('.ckst-mc') || document;
        var q = fold(inp.value.trim());
        $$('.ckst-mrow', root).forEach(function (r) {
            r.hidden = q && (r.getAttribute('data-search') || '').indexOf(q) < 0;
        });
        $$('[data-lgroup]', root).forEach(function (g) {
            g.hidden = !$$('.ckst-mrow', g).some(function (r) {
                return !r.hidden;
            });
        });
    });
    $$('[data-filter-cards]').forEach(function (inp) {
        inp.addEventListener('input', function () {
            var q = fold(inp.value.trim());
            $$('.ckst-lcard').forEach(function (c) {
                c.hidden = q && (c.getAttribute('data-search') || '').indexOf(q) < 0;
            });
        });
    });

    $$('[data-rail]').forEach(function (r) {
        var t = $('[data-rail-track]', r);
        var go = function (d) {
            t.scrollBy({ left: d * t.clientWidth * 0.85, behavior: 'smooth' });
        };
        $('[data-rail-prev]', r).addEventListener('click', function () {
            go(-1);
        });
        $('[data-rail-next]', r).addEventListener('click', function () {
            go(1);
        });
    });

    function cdParts(ts) {
        var d = Math.max(0, ts * 1000 - Date.now()) / 1000;
        return {
            d: Math.floor(d / 86400),
            h: Math.floor((d % 86400) / 3600),
            m: Math.floor((d % 3600) / 60),
            s: Math.floor(d % 60),
            left: d,
        };
    }
    function tickCountdowns() {
        $$('[data-countdown]').forEach(function (el) {
            var p = cdParts(+el.getAttribute('data-countdown'));
            if (p.left <= 0) {
                el.innerHTML = '<span><b>Sắp bắt đầu</b></span>';
                return;
            }
            el.innerHTML =
                (p.d ? '<span><b>' + p.d + '</b><small>Ngày</small></span>' : '') +
                '<span><b>' +
                pad(p.h) +
                '</b><small>Giờ</small></span><span><b>' +
                pad(p.m) +
                '</b><small>Phút</small></span><span><b>' +
                pad(p.s) +
                '</b><small>Giây</small></span>';
        });
    }
    tickCountdowns();
    setInterval(tickCountdowns, 1000);

    var hlsLoading = null;
    function loadHls() {
        if (window.Hls) return Promise.resolve(window.Hls);
        if (hlsLoading) return hlsLoading;
        hlsLoading = new Promise(function (res, rej) {
            var s = document.createElement('script');
            s.src = CFG.hls;
            s.onload = function () {
                res(window.Hls);
            };
            s.onerror = rej;
            document.head.appendChild(s);
        });
        return hlsLoading;
    }

    function extractLinks(data) {
        var links = [],
            seen = {};
        function kind(u) {
            if (/\.(png|jpe?g|gif|svg|webp|ico)(\?|$)/i.test(u)) return null;
            if (/\.m3u8(\?|$)/i.test(u) || /\/hls\//i.test(u)) return 'hls';
            if (/\.(mp4|webm)(\?|$)/i.test(u)) return 'mp4';
            if (/\.flv(\?|$)/i.test(u)) return null;
            return 'iframe';
        }
        function add(u, label, hint) {
            if (typeof u !== 'string' || !/^https?:\/\//i.test(u) || seen[u]) return;
            var k = hint || kind(u);
            if (!k) return;
            seen[u] = 1;
            links.push({ url: u, type: k, label: label });
        }
        (function walk(o, label, depth) {
            if (depth > 6 || o == null) return;
            if (typeof o === 'string') {
                add(o, label);
                return;
            }
            if (Array.isArray(o)) {
                o.forEach(function (x) {
                    walk(x, label, depth + 1);
                });
                return;
            }
            if (typeof o === 'object') {
                var lb = o.name || o.label || o.title || o.server || o.quality || o.lang || label;
                Object.keys(o).forEach(function (k) {
                    var v = o[k];
                    var hint = /iframe|embed/i.test(k) ? 'iframe' : /m3u8|hls/i.test(k) ? 'hls' : null;
                    if (typeof v === 'string') {
                        if (!/logo|image|img|thumb|poster|avatar|flag/i.test(k))
                            add(v, typeof lb === 'string' ? lb : null, hint);
                    } else walk(v, typeof lb === 'string' ? lb : label, depth + 1);
                });
            }
        })(data, null, 0);
        links.sort(function (a, b) {
            var r = { hls: 0, mp4: 1, iframe: 2 };
            return r[a.type] - r[b.type];
        });
        return links;
    }

    function Player(el) {
        this.el = el;
        this.video = $('.ckst-player-video', el);
        this.frame = $('.ckst-player-frame', el);
        this.scene = $('[data-scene]', el);
        this.msg = $('[data-msg]', el);
        this.srv = $('[data-servers]', el);
        this.links = [];
        this.idx = 0;
        this.hls = null;
        this.timer = null;
        this.cd = null;
        this.token = 0;
        var self = this;
        $('[data-retry]', el).addEventListener('click', function () {
            if (self.el.classList.contains('ckst-can-retry')) {
                self.el.classList.remove('ckst-can-retry');
                self.load();
            }
        });
        this.um = $('[data-unmute]', el);
        if (this.um)
            this.um.addEventListener('click', function () {
                self.video.muted = false;
                self.video.volume = 1;
                self.um.hidden = true;
                var p = self.video.play();
                if (p && p.catch) p.catch(function () {});
            });
        var stage = $('.ckst-player-stage', el),
            fsb = $('[data-fs]', el);
        var fill = function (on) {
            stage.classList.toggle('ckst-is-full', on);
            document.documentElement.classList.toggle('ckst-is-locked', on);
        };
        var toggleFs = function () {
            var d = document,
                on = d.fullscreenElement || d.webkitFullscreenElement;
            if (on) {
                (d.exitFullscreen || d.webkitExitFullscreen).call(d);
                return;
            }
            if (stage.classList.contains('ckst-is-full')) fill(false);
            else if (stage.requestFullscreen)
                stage.requestFullscreen().catch(function () {
                    fill(true);
                });
            else if (stage.webkitRequestFullscreen) stage.webkitRequestFullscreen();
            else fill(true);
        };
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && stage.classList.contains('ckst-is-full')) fill(false);
        });
        this.video.addEventListener('webkitbeginfullscreen', function () {
            self.video.webkitExitFullscreen();
            fill(true);
        });
        if (fsb) fsb.addEventListener('click', toggleFs);
        ['fullscreenchange', 'webkitfullscreenchange'].forEach(function (ev) {
            document.addEventListener(ev, function () {
                var fe = document.fullscreenElement || document.webkitFullscreenElement;
                if (fe === self.video) {
                    var ex = document.exitFullscreen || document.webkitExitFullscreen;
                    Promise.resolve(ex && ex.call(document)).then(function () {
                        setTimeout(toggleFs, 60);
                    });
                }
            });
        });
        this.video.addEventListener('dblclick', function (e) {
            e.preventDefault();
            toggleFs();
        });
        var th = $('[data-theater]', el);
        if (th)
            th.addEventListener('click', function () {
                document.body.classList.toggle('ckst-theater');
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        var sh = $('[data-share]', el);
        if (sh)
            sh.addEventListener('click', function () {
                var u = self.m.url || location.href,
                    t = 'Trực tiếp ' + self.m.home.name + ' vs ' + self.m.away.name;
                if (navigator.share) navigator.share({ title: t, url: u }).catch(function () {});
                else if (navigator.clipboard)
                    navigator.clipboard.writeText(u).then(function () {
                        sh.querySelector('span').textContent = 'Đã copy!';
                        setTimeout(function () {
                            sh.querySelector('span').textContent = 'Chia sẻ';
                        }, 1800);
                    });
            });
        this.setMatch(JSON.parse($('[data-match]', el).textContent), true);
    }
    Player.prototype.stop = function () {
        clearTimeout(this.timer);
        if (this.hls) {
            this.hls.destroy();
            this.hls = null;
        }
        this.video.pause();
        this.video.removeAttribute('src');
        this.video.load();
        this.video.hidden = true;
        this.frame.src = 'about:blank';
        this.frame.hidden = true;
        this.scene.hidden = false;
        this.el.classList.remove('ckst-is-playing', 'ckst-can-retry');
        if (this.um) this.um.hidden = true;
    };
    Player.prototype.setMatch = function (m, first) {
        this.m = m;
        this.loaded = false;
        this.el.setAttribute('data-eid', m.eid || '');
        this.el.setAttribute('data-mid', m.id);
        if (!first) {
            var el = this.el;
            var teams = $$('.ckst-scene-team', el);
            [
                ['home', 0],
                ['away', 1],
            ].forEach(function (p) {
                var t = m[p[0]],
                    box = teams[p[1]];
                var old = box.querySelector('.ckst-tlogo, .ckst-ph');
                var tmp = document.createElement('div');
                tmp.innerHTML = img(t.logo, t.name, 'ckst-tlogo', 96);
                old.replaceWith(tmp.firstChild);
                box.querySelector('b').textContent = t.name;
            });
            var lg = $('.ckst-scene-lg', el);
            lg.innerHTML =
                img(m.llogo || (m.league && m.league.logo), m.league, 'ckst-ll', 20) +
                esc(typeof m.league === 'string' ? m.league : m.league.name);
        }
        this.render();
        this.load();
    };
    Player.prototype.render = function () {
        var m = this.m,
            el = this.el,
            sc = hasScore(m);
        ['is-live', 'is-ft', 'is-ns', 'is-off'].forEach(function (c) {
            el.classList.remove(c);
        });
        el.classList.add('ckst-is-' + state(m));
        var b = $('.ckst-scene-top [data-st]', el);
        if (b) b.outerHTML = badge(m);
        $('.ckst-scene-score', el).hidden = !sc;
        $('[data-count]', el).hidden = sc;
        if (sc) {
            $('.ckst-scene-score [data-sh]', el).textContent = m.gh;
            $('.ckst-scene-score [data-sa]', el).textContent = m.ga;
        } else $('[data-count]', el).textContent = m.time;
    };
    Player.prototype.say = function (t) {
        this.msg.textContent = t;
    };
    Player.prototype.countdown = function () {
        var self = this;
        clearInterval(this.cd);
        if (state(this.m) !== 'ns') return;
        var run = function () {
            var p = cdParts(self.m.ts);
            if (p.left <= 0) {
                self.say('Trận đấu sắp bắt đầu – đang chờ tín hiệu…');
                return;
            }
            self.say('Bóng lăn sau ' + (p.d ? p.d + ' ngày ' : '') + pad(p.h) + ':' + pad(p.m) + ':' + pad(p.s));
        };
        run();
        this.cd = setInterval(run, 1000);
    };
    Player.prototype.renderServers = function () {
        var self = this;
        if (!this.links.length) {
            this.srv.innerHTML =
                '<span class="ckst-servers-l">Nguồn phát:</span><button type="button" class="ckst-srv" disabled>Chưa có tín hiệu</button>';
            return;
        }
        this.srv.innerHTML =
            '<span class="ckst-servers-l">Nguồn phát:</span>' +
            this.links
                .map(function (l, i) {
                    var name = l.label && l.label.length < 28 ? l.label : 'Server ' + (i + 1);
                    var mic = /^BLV/i.test(name)
                        ? '<svg viewBox="0 0 24 24"><rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10a7 7 0 0 0 14 0M12 17v4"/></svg>'
                        : '';
                    return (
                        '<button type="button" class="ckst-srv' +
                        (i === self.idx ? ' ckst-on' : '') +
                        '" data-i="' +
                        i +
                        '">' +
                        mic +
                        esc(name) +
                        '</button>'
                    );
                })
                .join('');
        $$('.ckst-srv', this.srv).forEach(function (b) {
            b.addEventListener('click', function () {
                self.play(+b.getAttribute('data-i'));
            });
        });
    };
    Player.prototype.load = function () {
        var self = this,
            m = this.m,
            tk = ++this.token;
        this.stop();
        this.links = [];
        this.idx = 0;
        if (API.includes('?tc-api=')) {
            // The Local adapter supplies scores only. Never request a media token.
            this.srv.textContent = 'Nguồn phát chưa được cấp quyền trên Local';
            this.say('Trình phát đang khóa');
            return;
        }
        this.srv.innerHTML =
            '<span class="ckst-servers-l">Nguồn phát:</span><button type="button" class="ckst-srv ckst-on" disabled>Đang dò tín hiệu…</button>';
        var s = state(m);
        this.say(
            s === 'live'
                ? 'Đang kết nối tín hiệu trực tiếp…'
                : s === 'ft'
                  ? 'Trận đấu đã kết thúc'
                  : s === 'off'
                    ? 'Trận đấu bị hoãn / huỷ'
                    : ''
        );
        this.countdown();
        var fromStreams = function (list) {
            return (list || [])
                .filter(function (x) {
                    return x && x.url;
                })
                .map(function (x) {
                    return { url: x.url, type: x.type || 'hls', label: x.label };
                });
        };
        var initial = fromStreams(m.streams);
        var q = [];
        if (m.id) q.push('mid=' + m.id);
        if (m.eid) q.push('ev=' + encodeURIComponent(m.eid));
        var getLinks =
            initial.length && !this.loaded
                ? Promise.resolve(initial)
                : fetch(CFG.rest + (CFG.rest.indexOf('?') > -1 ? '&' : '?') + q.join('&'), { cache: 'no-store' })
                      .then(function (r) {
                          return r.ok ? r.json() : null;
                      })
                      .then(function (d) {
                          return fromStreams(d && d.streams);
                      })
                      .catch(function () {
                          return [];
                      })
                      .then(function (l) {
                          if (l.length || !m.id) return l;
                          return fetch(API + 'stream/' + m.id, { cache: 'no-store' })
                              .then(function (r) {
                                  return r.ok ? r.json() : null;
                              })
                              .then(function (d) {
                                  return d ? extractLinks(d) : [];
                              })
                              .catch(function () {
                                  return [];
                              });
                      });
        this.loaded = true;
        getLinks.then(function (links) {
            if (tk !== self.token) return;
            if (!links.length && CFG.fallback && s === 'live') links = extractLinks([CFG.fallback]);
            self.links = links;
            self.renderServers();
            if (links.length) {
                self.play(0);
                return;
            }
            if (s === 'live') {
                self.say('↻ Đang chờ tín hiệu – tự thử lại sau 60s');
                self.el.classList.add('ckst-can-retry');
                self.timer = setTimeout(function () {
                    self.load();
                }, 60000);
            } else if (s === 'ns') {
                var wait = m.ts * 1000 - Date.now();
                if (wait < 30 * 60000)
                    self.timer = setTimeout(function () {
                        self.load();
                    }, 60000);
                else
                    self.timer = setTimeout(
                        function () {
                            self.load();
                        },
                        Math.min(wait - 29 * 60000, 2147483000)
                    );
            }
        });
    };
    Player.prototype.play = function (i) {
        var self = this,
            l = this.links[i];
        if (!l) return;
        this.idx = i;
        clearTimeout(this.timer);
        clearInterval(this.cd);
        $$('.ckst-srv', this.srv).forEach(function (b) {
            b.classList.toggle('ckst-on', +b.getAttribute('data-i') === i);
        });
        if (this.hls) {
            this.hls.destroy();
            this.hls = null;
        }
        this.video.hidden = true;
        this.frame.hidden = true;
        this.frame.src = 'about:blank';
        var fail = function () {
            if (self.idx + 1 < self.links.length) self.play(self.idx + 1);
            else {
                self.stop();
                self.renderServers();
                self.say('↻ Tín hiệu chập chờn – tự kết nối lại sau 20s');
                self.el.classList.add('ckst-can-retry');
                self.timer = setTimeout(function () {
                    self.load();
                }, 20000);
            }
        };
        var show = function () {
            self.scene.hidden = true;
            self.el.classList.add('ckst-is-playing');
            if (self.um) self.um.hidden = l.type === 'iframe' || !self.video.muted;
        };
        if (l.type === 'iframe') {
            this.frame.hidden = false;
            this.frame.src = l.url;
            show();
            return;
        }
        var v = this.video;
        v.hidden = false;
        v.muted = true;
        var start = function () {
            show();
            var p = v.play();
            if (p && p.catch) p.catch(function () {});
        };
        var appleNative =
            /iPad|iPhone|iPod/.test(navigator.userAgent) ||
            /^((?!chrome|android|crios|fxios).)*safari/i.test(navigator.userAgent);
        var native = function (onFail) {
            v.src = l.url;
            v.onerror = function () {
                v.onerror = null;
                onFail();
            };
            start();
        };
        var viaHls = function (onFail) {
            loadHls()
                .then(function (Hls) {
                    if (!Hls.isSupported()) {
                        onFail();
                        return;
                    }
                    var h = new Hls({
                        lowLatencyMode: false,
                        backBufferLength: 30,
                        liveSyncDurationCount: 1,
                        manifestLoadingMaxRetry: 4,
                        levelLoadingMaxRetry: 4,
                        fragLoadingMaxRetry: 6,
                    });
                    var recovered = 0;
                    self.hls = h;
                    self.resting = false;
                    h.loadSource(l.url);
                    h.attachMedia(v);
                    h.on(Hls.Events.MANIFEST_PARSED, start);
                    h.on(Hls.Events.ERROR, function (e, d) {
                        if (!d.fatal) return;
                        if (d.type === Hls.ErrorTypes.MEDIA_ERROR && recovered++ < 2) {
                            h.recoverMediaError();
                            return;
                        }
                        if (d.type === Hls.ErrorTypes.NETWORK_ERROR && recovered++ < 3) {
                            setTimeout(function () {
                                h.startLoad();
                            }, 1500);
                            return;
                        }
                        h.destroy();
                        if (self.hls === h) self.hls = null;
                        onFail();
                    });
                })
                .catch(onFail);
        };
        if (l.type !== 'hls') {
            native(fail);
            return;
        }
        var canNative = !!v.canPlayType('application/vnd.apple.mpegurl');
        if (appleNative && canNative)
            native(function () {
                viaHls(fail);
            });
        else
            viaHls(function () {
                if (canNative) native(fail);
                else fail();
            });
    };
    Player.prototype.update = function (m) {
        var prev = state(this.m);
        var keep = {
            url: this.m.url,
            llogo: this.m.llogo,
            league: this.m.league,
            round: this.m.round,
            venue: this.m.venue,
        };
        this.m = Object.assign({}, this.m, { code: m.code, el: m.el, ex: m.ex, gh: m.gh, ga: m.ga }, keep);
        this.render();
        if (prev !== state(this.m) && !this.el.classList.contains('ckst-is-playing')) this.load();
    };

    Player.prototype.rest = function () {
        var self = this,
            h = this.hls,
            v = this.video;
        clearTimeout(this.restTimer);
        if (!h) return;
        if (this.inView !== false && !document.hidden) {
            if (!this.resting) return;
            this.resting = false;
            this.play(this.idx);
            return;
        }
        this.restTimer = setTimeout(function () {
            if (self.hls !== h || !v.muted || v.paused) return;
            self.resting = true;
            h.stopLoad();
            v.pause();
        }, 15000);
    };

    var players = $$('[data-player]').map(function (el) {
        var player = new Player(el);
        document.addEventListener('visibilitychange', function () {
            player.rest();
        });
        if (window.IntersectionObserver) {
            new IntersectionObserver(function (entries) {
                player.inView = entries[0].isIntersecting;
                player.rest();
            }).observe(el);
        }
        return player;
    });

    var hero = $('.ckst-hero [data-player]');
    if (hero) {
        var hp = players[0];
        var listEl = $('[data-playlist]');
        var list = listEl ? JSON.parse(listEl.textContent) : [];
        $$('.ckst-pitem[data-play]').forEach(function (it) {
            it.addEventListener('click', function (e) {
                if (e.metaKey || e.ctrlKey || e.shiftKey) return;
                e.preventDefault();
                var m = list[+it.getAttribute('data-play')];
                var live = window.__ckstLive && window.__ckstLive[m.id];
                if (live && m.id) {
                    m.code = live.code;
                    m.el = live.el;
                    m.ex = live.ex;
                    m.gh = live.gh;
                    m.ga = live.ga;
                }
                $$('.ckst-pitem').forEach(function (x) {
                    x.classList.toggle('ckst-on', x === it);
                });
                hp.setMatch(m);
                var t = $('[data-hi-title]'),
                    lg = $('[data-hi-league]'),
                    ln = $('[data-hi-link]');
                if (t) t.textContent = m.home.name + ' vs ' + m.away.name;
                if (lg) lg.textContent = m.league;
                if (ln) ln.href = m.url;
                if (window.innerWidth < 1080) hero.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
        var pl = $('.ckst-playlist'),
            hm = $('.ckst-hero-main');
        var sync = function () {
            if (pl && hm) pl.style.maxHeight = window.innerWidth > 1080 ? hm.offsetHeight + 'px' : '';
        };
        sync();
        window.addEventListener('resize', sync);
        if (window.ResizeObserver) new ResizeObserver(sync).observe(hm);
    }

    function patch(el, m) {
        var sc = hasScore(m);
        var sh = $$('[data-sh]', el),
            sa = $$('[data-sa]', el);
        var goal = false;
        sh.forEach(function (x) {
            var v = sc ? String(m.gh) : '';
            if (x.textContent !== v) {
                if (x.textContent !== '' && v !== '') goal = true;
                x.textContent = v;
            }
        });
        sa.forEach(function (x) {
            var v = sc ? String(m.ga) : '';
            if (x.textContent !== v) {
                if (x.textContent !== '' && v !== '') goal = true;
                x.textContent = v;
            }
        });
        if (sc)
            $$('.ckst-mrow-score i, .ckst-tile-score i, .ckst-points i', el).forEach(function (i) {
                i.textContent = i.closest('.ckst-tile-score') ? ':' : '-';
            });
        var st = $$('[data-st]', el).filter(function (x) {
            return !x.closest('[data-player]') || el.hasAttribute('data-player');
        });
        st.forEach(function (x) {
            if (x.closest('.ckst-tk')) {
                x.textContent = statusText(m, true);
                return;
            }
            var tmp = document.createElement('div');
            tmp.innerHTML = badge(m, !!x.closest('.ckst-pitem, .ckst-tile-top, .ckst-slive, .ckst-mrow-time'));
            x.replaceWith(tmp.firstChild);
        });
        ['is-live', 'is-ft', 'is-ns', 'is-off'].forEach(function (c) {
            if (el.classList.contains(c)) {
                el.classList.remove(c);
                el.classList.add('ckst-is-' + state(m));
            }
        });
        if (goal) {
            $$(
                '.ckst-mrow-score, .ckst-tile-score, .ckst-board-score, .ckst-scene-score, .ckst-hcard-score, .ckst-tk-s',
                el
            ).forEach(function (x) {
                x.classList.remove('ckst-flash');
                void x.offsetWidth;
                x.classList.add('ckst-flash');
            });
        }
    }
    function poll() {
        getJSON('live.json', 15000)
            .then(function (feed) {
                var list = normalize(feed),
                    map = {};
                list.forEach(function (m) {
                    map[m.id] = m;
                });
                window.__ckstLive = map;
                $$('[data-live-count]').forEach(function (x) {
                    x.textContent = list.filter(function (m) {
                        return state(m) === 'live';
                    }).length;
                });
                $$('[data-mid]').forEach(function (el) {
                    var m = map[+el.getAttribute('data-mid')];
                    if (!m) return;
                    if (el.hasAttribute('data-player')) {
                        var p = players.filter(function (x) {
                            return x.el === el;
                        })[0];
                        if (p) p.update(m);
                        return;
                    }
                    patch(el, m);
                });
            })
            .catch(function () {});
    }
    function lvCode(st) {
        st = String(st || '').toUpperCase();
        return st === 'PEND' ? 'PST' : ['FT', 'NS', 'HT', '1H', '2H'].indexOf(st) > -1 ? st : st ? 'LIVE' : 'NS';
    }
    function pollRooms() {
        if (API.includes('?tc-api=')) return;
        getJSON('video/livestream.json', 20000)
            .then(function (feed) {
                var map = {};
                (feed.events || []).forEach(function (e) {
                    var c = lvCode(e.st),
                        sc = e.sc || {},
                        show = ['LIVE', '1H', '2H', 'HT', 'FT'].indexOf(c) > -1 && sc.ft;
                    map[e.id] = {
                        code: c,
                        el: e.lt && ['LIVE', '1H', '2H'].indexOf(c) > -1 ? String(e.lt) : '',
                        ex: '',
                        gh: show ? String(sc.ft[0]) : '',
                        ga: show ? String(sc.ft[1]) : '',
                    };
                });
                var live = window.__ckstLive || {};
                $$('[data-eid]').forEach(function (el) {
                    var eid = el.getAttribute('data-eid'),
                        mid = +el.getAttribute('data-mid');
                    if (!eid || !map[eid] || (mid && live[mid])) return;
                    if (el.hasAttribute('data-player')) {
                        var p = players.filter(function (x) {
                            return x.el === el;
                        })[0];
                        if (p) p.update(map[eid]);
                        return;
                    }
                    patch(el, map[eid]);
                });
            })
            .catch(function () {});
    }
    setTimeout(pollRooms, 4000);
    setInterval(function () {
        if (!document.hidden) pollRooms();
    }, 60000);

    setTimeout(poll, 4000);
    setInterval(
        function () {
            if (!document.hidden) poll();
        },
        (CFG.poll || 30) * 1000
    );
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) poll();
    });

    var modal = $('[data-search-modal]'),
        sInput = $('[data-search-input]'),
        sRes = $('[data-search-res]');
    var index = null;
    function buildIndex() {
        if (index) return Promise.resolve(index);
        return Promise.all([
            getJSON('hot.json', 120000),
            getJSON('live.json', 15000).catch(function () {
                return null;
            }),
        ]).then(function (r) {
            var map = {};
            normalize(r[0]).forEach(function (m) {
                map[m.id] = m;
            });
            normalize(r[1]).forEach(function (m) {
                map[m.id] = m;
            });
            index = Object.keys(map).map(function (k) {
                var m = map[k];
                m.q = fold(m.home.name + ' ' + m.away.name + ' ' + m.league.name + ' ' + m.league.country);
                return m;
            });
            return index;
        });
    }
    function row(m) {
        var sc = hasScore(m),
            s = state(m);
        return (
            '<a class="ckst-mrow ckst-is-' +
            s +
            '" href="' +
            esc(urlMatch(m)) +
            '"><span class="ckst-mrow-time">' +
            badge(m, true) +
            '</span>' +
            '<span class="ckst-mrow-team ckst-h"><span class="ckst-nm">' +
            esc(m.home.name) +
            '</span>' +
            img(m.home.logo, m.home.name, 'ckst-tl', 26) +
            '</span>' +
            '<span class="ckst-mrow-score"><b>' +
            (sc ? esc(m.gh) : '') +
            '</b><i>' +
            (sc ? '-' : 'VS') +
            '</i><b>' +
            (sc ? esc(m.ga) : '') +
            '</b></span>' +
            '<span class="ckst-mrow-team ckst-a">' +
            img(m.away.logo, m.away.name, 'ckst-tl', 26) +
            '<span class="ckst-nm">' +
            esc(m.away.name) +
            '</span></span></a>'
        );
    }
    function doSearch() {
        var q = fold(sInput.value.trim());
        if (q.length < 2) {
            sRes.innerHTML =
                '<p class="ckst-search-hint">Gõ ít nhất 2 ký tự để tìm trong hàng trăm trận đấu hôm nay và 7 ngày tới.</p>';
            return;
        }
        sRes.innerHTML = '<p class="ckst-search-hint">Đang tìm…</p>';
        buildIndex()
            .then(function (idx) {
                var words = q.split(/\s+/);
                var hits = idx.filter(function (m) {
                    return words.every(function (w) {
                        return m.q.indexOf(w) > -1;
                    });
                });
                var rank = { live: 0, ns: 1, ft: 2, off: 3 };
                hits.sort(function (a, b) {
                    return rank[state(a)] - rank[state(b)] || a.ts - b.ts;
                });
                if (!hits.length) {
                    sRes.innerHTML = '<p class="ckst-search-hint">Không tìm thấy trận đấu phù hợp.</p>';
                    return;
                }
                var html = '',
                    last = '';
                var lbl = { live: 'Đang trực tiếp', ns: 'Sắp diễn ra', ft: 'Đã kết thúc', off: 'Hoãn / huỷ' };
                hits.slice(0, 40).forEach(function (m) {
                    var s = state(m);
                    if (s !== last) {
                        html += '<h5>' + lbl[s] + '</h5>';
                        last = s;
                    }
                    html += row(m);
                });
                sRes.innerHTML = html;
            })
            .catch(function () {
                sRes.innerHTML = '<p class="ckst-search-hint">Không tải được dữ liệu, thử lại sau.</p>';
            });
    }
    function openSearch() {
        if (!modal) return;
        modal.hidden = false;
        document.body.classList.add('ckst-no-scroll');
        setTimeout(function () {
            sInput.focus();
        }, 30);
        // Fetch on input so the search error handler can offer a retry.
    }
    function closeSearch() {
        if (!modal) return;
        modal.hidden = true;
        document.body.classList.remove('ckst-no-scroll');
    }
    $$('[data-open-search]').forEach(function (b) {
        b.addEventListener('click', openSearch);
    });
    if (modal) {
        $('[data-close-search]').addEventListener('click', closeSearch);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeSearch();
        });
        var deb;
        sInput.addEventListener('input', function () {
            clearTimeout(deb);
            deb = setTimeout(doSearch, 160);
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeSearch();
        if (e.key === '/' && !/INPUT|TEXTAREA/.test(document.activeElement.tagName)) {
            e.preventDefault();
            openSearch();
        }
    });

    var vm = $('[data-vmodal]');
    if (vm) {
        var vf = $('[data-vmodal-frame]', vm),
            vt = $('[data-vmodal-title]', vm);
        var closeV = function () {
            vm.hidden = true;
            vf.src = 'about:blank';
            document.body.classList.remove('ckst-no-scroll');
        };
        document.addEventListener('click', function (e) {
            var b = e.target.closest('[data-yt]');
            if (!b) return;
            e.preventDefault();
            vt.textContent = b.getAttribute('data-title') || '';
            vf.src =
                'https://www.youtube-nocookie.com/embed/' +
                encodeURIComponent(b.getAttribute('data-yt')) +
                '?autoplay=1&rel=0&modestbranding=1&playsinline=1';
            vm.hidden = false;
            document.body.classList.add('ckst-no-scroll');
        });
        $('[data-vmodal-close]', vm).addEventListener('click', closeV);
        vm.addEventListener('click', function (e) {
            if (e.target === vm) closeV();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !vm.hidden) closeV();
        });
    }

    $$('[data-days]').forEach(function (root) {
        var links = $$('[data-day-link]', root),
            panes = $$('[data-day]', root);
        var title = $('[data-day-title]', root),
            count = $('[data-day-count]', root);
        var def = root.getAttribute('data-default');
        function show(d, scroll) {
            var link = links.filter(function (a) {
                return a.getAttribute('data-day-link') === d;
            })[0];
            if (!link) {
                d = def;
                link = links.filter(function (a) {
                    return a.getAttribute('data-day-link') === d;
                })[0];
            }
            links.forEach(function (a) {
                a.classList.toggle('ckst-on', a === link);
            });
            panes.forEach(function (p) {
                p.hidden = p.getAttribute('data-day') !== d;
                if (!p.hidden && p.dataset.dayLoad === '') {
                    p.dataset.dayLoad = 'busy';
                    fetch(
                        CFG.restRoot + 'ckst/v1/day?type=' + (root.getAttribute('data-type') || 'schedule') + '&date=' + d
                    )
                        .then(function (r) {
                            return r.json();
                        })
                        .then(function (j) {
                            if (j && j.html) {
                                p.innerHTML = j.html;
                                delete p.dataset.dayLoad;
                            }
                        })
                        .catch(function () {
                            p.dataset.dayLoad = '';
                            p.innerHTML =
                                '<div class="ckst-mc-b"><div class="ckst-empty"><p>Không tải được dữ liệu, thử lại sau.</p></div></div>';
                        });
                }
            });
            if (link) {
                if (title) title.textContent = link.getAttribute('data-label');
                if (count) count.textContent = link.getAttribute('data-count');
                if (link.scrollIntoView && link.parentNode.scrollWidth > link.parentNode.clientWidth)
                    link.parentNode.scrollTo({
                        left: link.offsetLeft - link.parentNode.clientWidth / 2 + link.clientWidth / 2,
                        behavior: scroll ? 'smooth' : 'auto',
                    });
            }
        }
        var cur = function () {
            return decodeURIComponent(location.hash.replace('#', ''));
        };
        links.forEach(function (a) {
            a.addEventListener('click', function (e) {
                e.preventDefault();
                var d = a.getAttribute('data-day-link');
                if (history.replaceState) history.replaceState(null, '', d === def ? location.pathname : '#' + d);
                else location.hash = d;
                show(d, true);
            });
        });
        window.addEventListener('hashchange', function () {
            show(cur() || def, true);
        });
        if (/^\d{4}-\d{2}-\d{2}$/.test(cur())) show(cur(), false);
    });

    $$('select[data-goto]').forEach(function (s) {
        s.addEventListener('change', function () {
            if (s.value) location.href = s.value;
        });
    });

    document.addEventListener('click', function (e) {
        var b = e.target.closest('[data-play-src]');
        if (!b) return;
        var i = b.getAttribute('data-play-src'),
            srv = $('.ckst-srv[data-i="' + i + '"]');
        if (srv) srv.click();
        var p = $('.ckst-player');
        if (p) p.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });

    var lp = $('[data-lpick]'),
        lpb = $('[data-open-lpick]');
    if (lp && lpb) {
        lpb.addEventListener('click', function () {
            lp.hidden = !lp.hidden;
            lpb.classList.toggle('ckst-on', !lp.hidden);
            if (!lp.hidden) {
                var q = $('[data-lpick-q]', lp);
                if (q) q.focus();
            }
        });
        var q = $('[data-lpick-q]', lp);
        q.addEventListener('input', function () {
            var v = fold(q.value.trim());
            $$('[data-lpick-c]', lp).forEach(function (c) {
                var any = false;
                $$('a', c).forEach(function (a) {
                    var ok = !v || (a.getAttribute('data-s') || '').indexOf(v) > -1;
                    a.hidden = !ok;
                    any = any || ok;
                });
                c.hidden = !any;
            });
        });
    }

    var tt = $('.ckst-totop');
    if (tt)
        window.addEventListener(
            'scroll',
            function () {
                tt.classList.toggle('ckst-show', window.scrollY > 900);
            },
            { passive: true }
        );
})();
