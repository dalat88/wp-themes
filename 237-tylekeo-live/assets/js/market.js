(function () {
    'use strict';

    var data = document.getElementById('tll-cfg-data');
    var cfg = data ? JSON.parse(data.textContent) : {};

    function priceKeys(box) {
        var out = {};
        box.querySelectorAll('.tll-bazaar tbody tr').forEach(function (row) {
            var link = row.querySelector('.tll-matchup');
            if (!link) {
                return;
            }
            row.querySelectorAll('.tll-rateone').forEach(function (cell, i) {
                out[link.getAttribute('href') + '|' + i] = { cell: cell, price: parseFloat(cell.textContent) };
            });
        });
        return out;
    }
    function refresh(panel) {
        fetch(cfg.api + 'inplay?n=' + panel.dataset.inplay)
            .then(function (res) {
                return res.ok ? res.json() : Promise.reject(res.status);
            })
            .then(function (res) {
                var old = priceKeys(panel);
                panel.innerHTML = res.html;
                document.querySelectorAll('[data-count-live]').forEach(function (el) {
                    el.textContent = res.n;
                });
                var now = priceKeys(panel);
                Object.keys(now).forEach(function (key) {
                    if (old[key] && old[key].price !== now[key].price) {
                        now[key].cell.classList.add('tll-as-flash');
                    }
                });
            })
            .catch(function () {});
    }
    var panels = document.querySelectorAll('[data-inplay]');
    if (panels.length && cfg.api && window.IntersectionObserver) {
        var seen = new Set();
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                seen[entry.isIntersecting ? 'add' : 'delete'](entry.target);
            });
        });
        panels.forEach(function (panel) {
            observer.observe(panel);
        });
        setInterval(function () {
            if (!document.hidden) {
                seen.forEach(refresh);
            }
        }, 30000);
    }

    function refreshRows() {
        var rows = document.querySelectorAll('.tll-pairing.tll-as-live, .tll-pairing.tll-as-ht');
        if (
            document.hidden ||
            ![].some.call(rows, function (row) {
                return row.querySelector('.tll-priceline-bazaar');
            })
        ) {
            return;
        }
        fetch(cfg.api + 'prices')
            .then(function (res) {
                return res.ok ? res.json() : {};
            })
            .then(function (prices) {
                rows.forEach(function (row) {
                    var html = prices[row.dataset.mid];
                    var cells = row.querySelectorAll('.tll-priceline-bazaar');
                    if (!html || cells.length !== 3) {
                        return;
                    }
                    var box = document.createElement('template');
                    box.innerHTML = html;
                    [].slice.call(box.content.children).forEach(function (cell, i) {
                        cells[i].replaceWith(cell);
                    });
                });
            })
            .catch(function () {});
    }
    if (cfg.api) {
        setInterval(refreshRows, 30000);
    }

    document.addEventListener('click', function (e) {
        var pick = e.target.closest('[data-market-pick]');
        if (!pick) {
            return;
        }
        var box = pick.closest('[data-market]');
        box.dataset.market = pick.dataset.marketPick;
        pick.parentNode.querySelectorAll('[data-market-pick]').forEach(function (b) {
            b.setAttribute('aria-pressed', b === pick ? 'true' : 'false');
        });
    });

    document.addEventListener('click', function (e) {
        var card = e.target.closest('[data-video]');
        if (!card || e.metaKey || e.ctrlKey || e.shiftKey) {
            return;
        }
        e.preventDefault();
        var frame = document.createElement('iframe');
        frame.src = 'https://www.youtube-nocookie.com/embed/' + card.dataset.video + '?autoplay=1&rel=0';
        frame.title = card.querySelector('b').textContent;
        frame.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
        frame.allowFullscreen = true;
        card.querySelector('.tll-reel-shot').replaceChildren(frame);
        card.removeAttribute('data-video');
    });
})();
