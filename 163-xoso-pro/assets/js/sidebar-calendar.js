(() => {
    function jsonData(id) {
        var el = document.getElementById(id);
        try {
            return el ? JSON.parse(el.textContent) : null;
        } catch (e) {
            return null;
        }
    }

    const regions = document.querySelectorAll('.xp-region-disclosure');
    regions.forEach((region) => {
        region.addEventListener('toggle', () => {
            if (region.open)
                regions.forEach((other) => {
                    if (other !== region) other.open = false;
                });
        });
    });

    const root = document.querySelector('.xp-overview-calendar');
    if (!root) return;
    const form = root.querySelector('form');
    const parseDate = (value) => {
        const p = value.split('-').map(Number);
        return new Date(p[0], p[1] - 1, p[2]);
    };
    const today = parseDate(root.dataset.today);
    let selected = parseDate(root.dataset.selected);
    let month = new Date(selected.getFullYear(), selected.getMonth(), 1);
    let availableDays = new Set();
    let loadSequence = 0;
    const status = document.createElement('p');
    status.className = 'xp-calendar-status';
    status.setAttribute('role', 'status');
    form.appendChild(status);
    const dateValue = (date) =>
        `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
    function announce() {
        form.elements.xoso_day.value = dateValue(selected);
        form.requestSubmit();
    }
    form.addEventListener('submit', (event) => {
        const config = jsonData('xp-calendar-routes-data');
        event.preventDefault();
        if (!config || !availableDays.has(form.elements.xoso_day.value)) return;
        const date = form.elements.xoso_day.value;
        const place = form.elements.xoso_place.value;
        const pattern = config.patterns[place] || config.patterns[''];
        const bits = date.split('-');
        window.location.assign(pattern.replace('__DATE__', bits[2] + '-' + bits[1] + '-' + bits[0]));
    });
    function render() {
        root.querySelector('.xp-calendar-month strong').textContent =
            `${String(month.getMonth() + 1).padStart(2, '0')}/${month.getFullYear()}`;
        root.querySelector('[data-step="1"]').disabled =
            month.getFullYear() === today.getFullYear() && month.getMonth() === today.getMonth();
        root.querySelector('caption').textContent = `Lịch tra cứu ${dateValue(month).slice(0, 7)}`;
        const offset = (month.getDay() + 6) % 7;
        const days = new Date(month.getFullYear(), month.getMonth() + 1, 0).getDate();
        const tbody = root.querySelector('tbody');
        tbody.replaceChildren();
        for (let i = 0; i < Math.ceil((offset + days) / 7) * 7; i++) {
            if (i % 7 === 0) tbody.append(document.createElement('tr'));
            const td = document.createElement('td');
            const day = i - offset + 1;
            if (day > 0 && day <= days) {
                const date = new Date(month.getFullYear(), month.getMonth(), day);
                const enabled = date <= today && availableDays.has(dateValue(date));
                const cell = document.createElement(enabled ? 'button' : 'span');
                cell.textContent = String(day).padStart(2, '0');
                if (enabled) {
                    cell.type = 'button';
                    cell.setAttribute('aria-label', `${day}/${month.getMonth() + 1}/${month.getFullYear()}`);
                    if (dateValue(date) === dateValue(selected)) {
                        cell.className = 'xp-is-selected';
                        cell.setAttribute('aria-pressed', 'true');
                    }
                    cell.addEventListener('click', () => {
                        selected = date;
                        render();
                        announce();
                    });
                } else {
                    cell.className = 'xp-is-unavailable';
                    cell.setAttribute('aria-disabled', 'true');
                    cell.title = 'Chưa có dữ liệu kết quả';
                }
                td.append(cell);
            }
            tbody.lastElementChild.append(td);
        }
    }
    root.querySelectorAll('[data-step]').forEach((button) => {
        button.addEventListener('click', () => {
            month = new Date(month.getFullYear(), month.getMonth() + Number(button.dataset.step), 1);
            loadDays();
        });
    });

    async function loadDays() {
        const sequence = ++loadSequence;
        availableDays = new Set();
        root.setAttribute('aria-busy', 'true');
        status.textContent = 'Đang tải ngày có kết quả…';
        render();
        try {
            const config = jsonData('xp-calendar-routes-data');
            const url = new URL(config.availability, window.location.href);
            url.searchParams.set('place', form.elements.xoso_place.value);
            url.searchParams.set('month', dateValue(month).slice(0, 7));
            const response = await fetch(url, { credentials: 'same-origin', headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('Calendar unavailable');
            const payload = await response.json();
            if (!Array.isArray(payload.days)) throw new Error('Invalid calendar data');
            if (sequence !== loadSequence) return;
            availableDays = new Set(payload.days);
            status.textContent = availableDays.size ? '' : 'Tháng này chưa có dữ liệu kết quả.';
        } catch {
            if (sequence !== loadSequence) return;
            status.textContent = 'Chưa tải được ngày có kết quả. Vui lòng thử lại.';
        } finally {
            if (sequence === loadSequence) {
                root.setAttribute('aria-busy', 'false');
                render();
            }
        }
    }
    form.elements.xoso_place.addEventListener('change', loadDays);
    loadDays();
})();

(() => {
    function jsonData(id) {
        var el = document.getElementById(id);
        try {
            return el ? JSON.parse(el.textContent) : null;
        } catch (e) {
            return null;
        }
    }

    const badges = document.querySelectorAll('[data-sidebar-live]');
    const config = jsonData('xp-sidebar-live-data');
    if (!badges.length || !config?.endpoint) return;
    let renderKey = document.querySelector('[data-render-key]')?.dataset.renderKey || '';
    let busy = false;
    function inWindow(region) {
        const parts = new Intl.DateTimeFormat('en-GB', {
            timeZone: 'Asia/Ho_Chi_Minh',
            hour: '2-digit',
            minute: '2-digit',
            hourCycle: 'h23',
        }).formatToParts(new Date());
        const minutes =
            Number(parts.find((p) => p.type === 'hour').value) * 60 +
            Number(parts.find((p) => p.type === 'minute').value);
        const window = config.windows[region];
        return window && minutes >= window.start && minutes < window.hour_end;
    }
    async function refresh() {
        badges.forEach((badge) => {
            if (!inWindow(badge.dataset.sidebarLive)) badge.hidden = true;
        });
        if (document.hidden || busy || !Array.from(badges).some((badge) => inWindow(badge.dataset.sidebarLive))) return;
        busy = true;
        try {
            const url = new URL(config.endpoint, window.location.href);
            if (renderKey) url.searchParams.set('render_key', renderKey);
            const response = await fetch(url, { credentials: 'same-origin', headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('Live status unavailable');
            const payload = await response.json();
            if (!payload.success || !Array.isArray(payload.sidebar_live)) throw new Error('Invalid live status');
            renderKey = payload.render_key || renderKey;
            badges.forEach((badge) => {
                badge.hidden =
                    !inWindow(badge.dataset.sidebarLive) || !payload.sidebar_live.includes(badge.dataset.sidebarLive);
            });
        } catch {
            badges.forEach((badge) => {
                badge.hidden = true;
            });
        } finally {
            busy = false;
        }
    }
    refresh();
    window.setInterval(refresh, 30000);
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) refresh();
    });
})();
