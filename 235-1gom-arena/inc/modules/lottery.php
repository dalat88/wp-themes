<?php
defined('ABSPATH') || exit;

add_action('init', function () {
    $p = GOAR_PATHS;
    $rules = array(
        '^' . $p['lottery'] . '/?$' => 'goar_view=lottery',
        '^' . $p['lottery'] . '/([a-z0-9-]+)/?$' => 'goar_view=lottery&goar_slug=$matches[1]',
        '^' . $p['lottery'] . '/(mien-bac|mien-trung|mien-nam)/(\d{2}-\d{2}-\d{4})/?$' => 'goar_view=lottery&goar_slug=$matches[1]&goar_date=$matches[2]',
        '^' . $p['lotstats'] . '/?$' => 'goar_view=lotstats',
        '^' . $p['lotstats'] . '/([a-z0-9-]+)/?$' => 'goar_view=lotstats&goar_slug=$matches[1]',
        '^' . $p['ticket'] . '/?$' => 'goar_view=ticket',
    ) + goar_lot_vl_rules();
    foreach ($rules as $regex => $query) {
        add_rewrite_rule($regex, 'index.php?' . $query, 'top');
    }
});

function goar_lot_vl_rules(): array
{
    $base = '^' . GOAR_PATHS['lottery'] . '/vietlott/([a-z0-9-]+)';
    return array(
        $base . '/?$' => 'goar_view=lottery&goar_slug=vietlott&goar_id=$matches[1]',
        $base . '/ky-(\d{3,8})/?$' => 'goar_view=lottery&goar_slug=vietlott&goar_id=$matches[1]&goar_tab=$matches[2]',
    );
}

add_action('wp_loaded', function () {
    $rules = get_option('rewrite_rules');
    if (is_array($rules) && $rules && goar_is_active() && array_diff_key(goar_lot_vl_rules(), $rules)) {
        flush_rewrite_rules(false);
    }
});

function goar_lot_vl_url(string $game = '', string $ky = ''): string
{
    $slug = goar_lot_vl_games()[$game]['slug'] ?? '';
    return goar_lottery_url('vietlott') . ($slug !== '' ? $slug . '/' . ($ky !== '' ? 'ky-' . $ky . '/' : '') : '');
}

function goar_lottery_url(string $target, string $date = '', string $view = 'lottery'): string
{
    $slug = goar_lot_regions()[$target]['slug'] ?? $target;
    return home_url('/' . GOAR_PATHS[$view] . '/' . $slug . '/' . ($date !== '' ? goar_lot_date_slug($date) . '/' : ''));
}

function goar_lottery_target(string $slug): string
{
    return goar_lot_region_from_slug($slug) ?: (goar_lot_province($slug) ? $slug : '');
}

function goar_lottery_name(string $target): string
{
    return goar_lot_regions()[$target]['name'] ?? goar_lot_province($target)['name'] ?? $target;
}

function goar_controller_lottery(): ?array
{
    $slug = (string) get_query_var('goar_slug');
    $raw = (string) get_query_var('goar_date');
    if ($slug === '') {
        $draws = array();
        foreach (array_keys(goar_lot_regions()) as $region) {
            $draws[$region] = goar_lot_region_draws($region, 1)[0] ?? null;
        }
        return array(
            'data' => array('page' => 'hub', 'draws' => array_filter($draws)),
            'title' => 'Kết quả xổ số hôm nay: XSMB, XSMT, XSMN, Vietlott',
            'desc' => 'Kết quả xổ số ba miền và Vietlott, tự cập nhật trong giờ quay.',
            'canonical' => goar_url('lottery'),
            'status' => array_filter($draws) ? 0 : 503,
        );
    }
    if ($slug === 'vietlott') {
        return goar_lottery_vietlott((string) get_query_var('goar_id'), (string) get_query_var('goar_tab'));
    }
    $target = goar_lottery_target($slug);
    if ($target === '') {
        return null;
    }
    if (!isset(goar_lot_regions()[$target])) {
        return goar_lottery_province($target);
    }
    $info = goar_lot_regions()[$target];
    $newest = goar_lot_region_draws($target, 1)[0] ?? null;
    if (!$newest) {
        return array('unavailable' => true);
    }
    $date = $raw === '' ? '' : goar_lot_date_from_slug($raw);
    if ($raw !== '' && ($date === '' || $date > goar_lot_today() || $date < goar_lot_min_date())) {
        return null;
    }
    $draw = $date === '' ? $newest : goar_lot_region_draw_on($target, $date);
    if (!$draw && $date !== goar_lot_today()) {
        return null;
    }
    $day = $date ?: $newest['d'];
    $label = goar_date_label($day);
    return array(
        'data' => array('page' => 'region', 'target' => $target, 'draw' => $draw, 'day' => $day, 'dated' => $date !== ''),
        'title' => $info['short'] . ($date !== '' ? ' ' . goar_time(strtotime($day . ' 12:00'), 'd/m/Y') : '') . ' — Kết quả xổ số ' . $info['name'] . ($date !== '' ? '' : ' mới nhất'),
        'desc' => 'Kết quả xổ số ' . $info['name'] . ' (' . $info['short'] . ') ' . $label . ': đủ các giải của từng đài, bảng lô tô đầu đuôi và các ngày quay gần đây.',
        'canonical' => goar_lottery_url($target, $date),
        'noindex' => !$draw,
    );
}

function goar_lottery_province(string $slug): array
{
    $p = goar_lot_province($slug);
    $draws = array_slice(goar_lot_province_draws($slug), 0, 7);
    if (!$draws) {
        return array('unavailable' => true);
    }
    $days = implode(' và ', array_map(fn ($d) => mb_strtolower(goar_lot_weekdays()[$d]['name']), $p['days']));
    return array(
        'data' => array('page' => 'province', 'target' => $slug, 'draws' => $draws, 'days' => $days),
        'title' => $p['code'] . ' — Kết quả xổ số ' . $p['name'] . ' mới nhất',
        'desc' => 'Kết quả xổ số ' . $p['name'] . ' (' . $p['code'] . ') quay ' . $days . ' hằng tuần: bảng giải kỳ mới nhất, bảng lô tô và 7 kỳ gần đây.',
        'canonical' => goar_lottery_url($slug),
    );
}

function goar_lottery_vietlott(string $id, string $ky): ?array
{
    $games = goar_lot_vl_games();
    if ($id === '') {
        $draws = array();
        foreach (array_keys($games) as $game) {
            $draws[$game] = goar_lot_vl_draws($game, 1)[0] ?? null;
        }
        return array(
            'data' => array('page' => 'vietlott', 'draws' => array_filter($draws)),
            'title' => 'Kết quả Vietlott hôm nay: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Keno, Bingo18',
            'desc' => 'Kết quả Vietlott mới nhất của cả 7 sản phẩm: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18, kèm cơ cấu giải từng kỳ.',
            'canonical' => goar_lot_vl_url(),
            'status' => array_filter($draws) ? 0 : 503,
        );
    }
    $game = goar_lot_vl_from_slug($id);
    if ($game === '') {
        return null;
    }
    if ($games[$game]['slug'] !== $id) {
        return array('redirect' => goar_lot_vl_url($game, $ky));
    }
    $name = $games[$game]['name'];
    if ($ky === '') {
        $draws = goar_lot_vl_draws($game, 31);
        if (!$draws) {
            return array('unavailable' => true);
        }
        return array(
            'data' => array('page' => 'vlgame', 'game' => $game, 'draw' => $draws[0], 'past' => array_slice($draws, 1, 30)),
            'title' => 'Kết quả ' . $name . ' mới nhất — Vietlott kỳ ' . $draws[0]['ky'],
            'desc' => 'Kết quả Vietlott ' . $name . ' kỳ ' . $draws[0]['ky'] . ' ' . goar_date_label($draws[0]['d']) . ': bộ số, cơ cấu giải, số vé trúng và 30 kỳ quay gần nhất.',
            'canonical' => goar_lot_vl_url($game),
        );
    }
    [$draw, $prev, $next] = goar_lot_vl_draw($game, $ky);
    if (!$draw) {
        return null;
    }
    return array(
        'data' => array('page' => 'vlky', 'game' => $game, 'draw' => $draw, 'prev' => $prev, 'next' => $next),
        'title' => 'Kết quả ' . $name . ' kỳ ' . $ky . ' ngày ' . goar_time(strtotime($draw['d'] . ' 12:00'), 'd/m/Y'),
        'desc' => 'Kết quả Vietlott ' . $name . ' kỳ ' . $ky . ' ' . goar_date_label($draw['d']) . ': ' . goar_lot_vl_summary($draw) . '. Cơ cấu giải và số vé trúng.',
        'canonical' => goar_lot_vl_url($game, $ky),
    );
}

function goar_controller_lotstats(): ?array
{
    $slug = (string) get_query_var('goar_slug');
    $target = $slug === '' ? 'mb' : goar_lottery_target($slug);
    if ($target === '') {
        return null;
    }
    if ($slug !== '' && $target === 'mb') {
        return array('redirect' => goar_url('lotstats'));
    }
    if (!goar_lot_stat_complete_draws($target, 30)) {
        return array('unavailable' => true);
    }
    $name = goar_lottery_name($target);
    return array(
        'data' => array('target' => $target, 'name' => $name),
        'title' => $slug === '' ? 'Thống kê xổ số: lô gan, tần suất, đầu đuôi' : 'Thống kê xổ số ' . $name . ': lô gan, tần suất',
        'desc' => 'Thống kê xổ số ' . $name . ': các cặp số lâu chưa về, tần suất 30 kỳ gần nhất và bảng đầu, đuôi lô tô theo kết quả đã quay.',
        'canonical' => $slug === '' ? goar_url('lotstats') : goar_lottery_url($target, '', 'lotstats'),
    );
}

function goar_controller_ticket(): array
{
    $ticket = preg_replace('/\D/', '', goar_input('ve'));
    $slug = sanitize_key(goar_input('dai'));
    $date = goar_input('ngay');
    $asked = $ticket !== '' || $slug !== '';
    $data = array('ticket' => $ticket, 'slug' => $slug, 'date' => goar_lot_valid_date($date) ? $date : goar_lot_today(), 'result' => $asked ? goar_lottery_check($ticket, $slug, $date) : null);
    return array(
        'data' => $data,
        'title' => 'Dò vé số online theo tỉnh và ngày quay',
        'desc' => 'Nhập dãy số trên vé, chọn đài và ngày mở thưởng để biết vé trúng giải nào.',
        'canonical' => goar_url('ticket'),
        'noindex' => $asked,
    );
}

function goar_lottery_check(string $ticket, string $slug, string $date): array
{
    $region = $slug === 'mien-bac' ? 'mb' : (goar_lot_province($slug)['region'] ?? '');
    if ($region === '') {
        return array('error' => 'Hãy chọn đài mở thưởng ghi trên vé.');
    }
    $len = $region === 'mb' ? 5 : 6;
    if (strlen($ticket) !== $len) {
        return array('error' => 'Vé ' . ($region === 'mb' ? 'miền Bắc có 5' : 'miền Trung và miền Nam có 6') . ' chữ số, bạn đã nhập ' . strlen($ticket) . '.');
    }
    if (!goar_lot_valid_date($date) || $date > goar_lot_today() || $date < goar_lot_min_date()) {
        return array('error' => 'Ngày mở thưởng chưa đúng.');
    }
    if (!goar_lot_region_draws($region)) {
        return array('error' => 'Chưa tải được kết quả xổ số. Bạn thử lại sau ít phút.');
    }
    $draw = goar_lot_region_draw_on($region, $date);
    $prizes = $draw ? ($region === 'mb' ? (reset($draw['ps']) ?: null) : ($draw['ps'][$slug] ?? null)) : null;
    if (!$prizes) {
        return array('error' => ($region === 'mb' ? 'Miền Bắc' : 'Đài ' . goar_lottery_name($slug)) . ' chưa có kết quả ngày ' . goar_time(strtotime($date . ' 12:00'), 'd/m/Y') . '.');
    }
    return array('wins' => goar_lot_check_ticket($ticket, $region, $prizes), 'complete' => goar_lot_draw_complete(array('ps' => array($prizes)) + $draw), 'region' => $region);
}

function goar_lot_number(string $n, int $digits): string
{
    if ($n === '') {
        return '<span class="goar-lot-n goar-at-wait" aria-label="Chưa quay">' . str_repeat('•', $digits) . '</span>';
    }
    return '<span class="goar-lot-n">' . (strlen($n) > 2 ? '<i>' . esc_html(substr($n, 0, -2)) . '</i>' : '') . esc_html(substr($n, -2)) . '</span>';
}

function goar_lot_table(array $draw): string
{
    $region = $draw['region'];
    $single = count($draw['ps']) < 2;
    $html = '<div class="goar-lot-scroller"><table class="goar-lot-table' . ($single ? ' goar-at-single' : '') . '"><thead><tr><th scope="col">Giải</th>';
    foreach (array_keys($draw['ps']) as $slug) {
        $p = goar_lot_province((string) $slug);
        $html .= '<th scope="col">' . ($p ? '<a href="' . esc_url(goar_lottery_url((string) $slug)) . '">' . esc_html($p['short']) . '</a>' : esc_html(goar_lottery_name($region))) . '</th>';
    }
    $html .= '</tr></thead><tbody>';
    foreach (goar_lot_prize_layout($region) as $prize => $count) {
        $html .= '<tr' . ($prize === 'db' ? ' class="goar-lot-summit"' : '') . '><th scope="row" title="' . esc_attr(goar_lot_prize_label($prize, false)) . '">' . esc_html(goar_lot_prize_label($prize)) . '</th>';
        foreach ($draw['ps'] as $prizes) {
            $numbers = array_pad(array_slice((array) ($prizes[$prize] ?? array()), 0, $count), $count, '');
            $html .= '<td><span class="goar-lot-digits">' . implode('', array_map(fn ($n) => goar_lot_number((string) $n, goar_lot_prize_digits($region, $prize)), $numbers)) . '</span></td>';
        }
        $html .= '</tr>';
    }
    return $html . '</tbody></table></div>';
}

function goar_lot_heads(array $draw): string
{
    $html = '';
    foreach ($draw['ps'] as $slug => $prizes) {
        $heads = array_fill(0, 10, array());
        foreach (goar_lot_column_loto($prizes) as $pair) {
            if (strlen($pair) === 2) {
                $heads[(int) $pair[0]][] = $pair;
            }
        }
        $special = substr(goar_lot_column_special($prizes), -2);
        $rows = '';
        foreach ($heads as $digit => $pairs) {
            sort($pairs);
            $cells = array();
            foreach ($pairs as $pair) {
                $cells[] = $pair === $special ? '<b>' . esc_html($pair) . '</b>' : esc_html($pair);
                $special = $pair === $special ? '' : $special;
            }
            $rows .= '<tr><th scope="row">' . $digit . '</th><td>' . (implode(', ', $cells) ?: '—') . '</td></tr>';
        }
        $html .= '<table class="goar-lot-heads"><caption>' . esc_html(goar_lot_province((string) $slug)['name'] ?? goar_lottery_name($draw['region'])) . '</caption><thead><tr><th scope="col">Đầu</th><th scope="col">Lô tô</th></tr></thead><tbody>' . $rows . '</tbody></table>';
    }
    return '<div class="goar-lot-loto">' . $html . '</div>';
}

function goar_lot_card(array $draw, bool $full = false): string
{
    $info = goar_lot_regions()[$draw['region']];
    $today = $draw['d'] === goar_lot_today();
    $running = $today && !goar_lot_draw_complete($draw);
    $url = add_query_arg(array('r' => $draw['region'], 'full' => (int) $full), rest_url('goar/v1/lottery'));
    return '<section class="goar-shelf goar-lot"' . ($running ? ' data-lot-url="' . esc_url($url) . '"' : '') . '>'
        . '<header class="goar-shelf-capline"><h2><a href="' . esc_url(goar_lottery_url($draw['region'])) . '">' . esc_html($info['short']) . '</a> <small>' . esc_html(goar_date_label($draw['d'])) . '</small></h2>'
        . ($running ? '<span class="goar-lot-running"><i class="goar-spot"></i>Đang quay</span>' : '<button type="button" class="goar-oval" data-lot-digits aria-pressed="false">2 số cuối</button>')
        . '</header><div class="goar-lot-core">' . goar_lot_table($draw) . ($full ? goar_lot_heads($draw) : '') . '</div></section>';
}

function goar_lot_vl_money($value): string
{
    $digits = preg_replace('/\D/', '', (string) $value);
    return $digits === '' ? '—' : number_format((float) $digits, 0, ',', '.') . 'đ';
}

function goar_lot_vl_schedule(string $game): string
{
    $g = goar_lot_vl_games()[$game];
    if (isset($g['every'])) {
        return 'Hằng ngày ' . $g['every'][0] . ' – ' . $g['every'][1] . ', ' . $g['every'][2] . ' phút một kỳ';
    }
    $days = count($g['days']) === 7 ? 'Hằng ngày' : implode(', ', array_map(fn ($d) => goar_lot_weekdays()[$d]['name'], $g['days']));
    return $days . ' lúc ' . implode(' và ', $g['times']);
}

function goar_lot_vl_summary(array $v): string
{
    if (goar_lot_vl_is($v['game'], 'digits')) {
        return 'giải đặc biệt ' . implode(' ', $v['pr']['db'] ?? array());
    }
    return implode(' ', $v['numbers']) . ($v['special'] !== '' ? ' | ' . $v['special'] : '');
}

function goar_lot_vl_extra(array $v): string
{
    if (goar_lot_vl_is($v['game'], 'keno')) {
        return ($v['stats']['even'] ?? 0) . ' chẵn · ' . ($v['stats']['big'] ?? 0) . ' lớn';
    }
    if (goar_lot_vl_is($v['game'], 'bingo')) {
        return 'Tổng ' . $v['total'] . ' · ' . $v['size'];
    }
    return goar_lot_vl_is($v['game'], 'jackpot') ? goar_lot_vl_money($v['jackpot']) : '';
}

function goar_lot_vl_result(array $v): string
{
    if (goar_lot_vl_is($v['game'], 'digits')) {
        $rows = '';
        foreach ($v['pr'] as $prize => $numbers) {
            $rows .= '<tr><th scope="row">' . esc_html(goar_lot_prize_label((string) $prize, false)) . '</th><td><span class="goar-lot-trios">' . implode('', array_map(fn ($n) => '<b>' . esc_html($n) . '</b>', $numbers)) . '</span></td></tr>';
        }
        return '<div class="goar-lot-scroller"><table class="goar-lot-prizes"><tbody>' . $rows . '</tbody></table></div>';
    }
    $balls = implode('', array_map(fn ($n) => '<li>' . esc_html($n) . '</li>', $v['numbers'])) . ($v['special'] !== '' ? '<li class="goar-at-extra" title="Số đặc biệt">' . esc_html($v['special']) . '</li>' : '');
    $html = '<ol class="goar-lot-balls' . (goar_lot_vl_is($v['game'], 'keno') ? ' goar-at-small' : '') . '">' . $balls . '</ol>';
    if (goar_lot_vl_is($v['game'], 'jackpot')) {
        $jackpots = array_filter(array($v['jackpot2'] !== '' ? 'Jackpot 1' : 'Jackpot' => $v['jackpot'], 'Jackpot 2' => $v['jackpot2']));
        return $html . implode('', array_map(fn ($label, $value) => '<p class="goar-lot-jackpot"><span>' . $label . '</span><b>' . esc_html(goar_lot_vl_money($value)) . '</b></p>', array_keys($jackpots), $jackpots));
    }
    return $html . '<p class="goar-lot-jackpot"><span>' . esc_html(goar_lot_vl_extra($v)) . '</span></p>';
}

function goar_lot_vl_prizes(array $v): string
{
    $html = '';
    $many = count($v['groups']) > 1;
    foreach ($v['groups'] as $i => $group) {
        $rows = '';
        foreach ((array) ($group['tiers'] ?? array()) as $tier) {
            $rows .= '<tr><th scope="row">' . esc_html((string) ($tier['name'] ?? '')) . '</th><td>' . esc_html(isset($tier['winners']) ? number_format((int) $tier['winners'], 0, ',', '.') : '—') . '</td><td>' . esc_html(goar_lot_vl_money($tier['value'] ?? '')) . '</td></tr>';
        }
        $table = '<div class="goar-lot-scroller"><table class="goar-lot-prizes"><thead><tr><th scope="col">Giải</th><th scope="col">Số vé trúng</th><th scope="col">Giá trị mỗi vé</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
        $html .= $many ? '<details class="goar-lot-pool"' . ($i === 0 ? ' open' : '') . '><summary>' . esc_html((string) ($group['name'] ?? '')) . '</summary>' . $table . '</details>' : $table;
    }
    return $html;
}

function goar_lot_vl_card(array $v, bool $full = false): string
{
    $v = $full ? goar_lot_vl_full($v) : $v;
    return '<section class="goar-shelf"><header class="goar-shelf-capline"><h2><a href="' . esc_url(goar_lot_vl_url($v['game'])) . '">' . esc_html(goar_lot_vl_games()[$v['game']]['name']) . '</a> <small>' . esc_html(goar_date_label($v['d'])) . '</small></h2>'
        . ($v['ky'] !== '' ? '<a class="goar-lot-ky" href="' . esc_url(goar_lot_vl_url($v['game'], $v['ky'])) . '">Kỳ ' . esc_html($v['ky']) . '</a>' : '')
        . '</header><div class="goar-shelf-core">' . goar_lot_vl_result($v) . ($full ? goar_lot_vl_prizes($v) : '') . '</div></section>';
}

function goar_lot_vl_past(array $draws): string
{
    $html = '';
    foreach ($draws as $v) {
        $html .= '<li><a href="' . esc_url(goar_lot_vl_url($v['game'], $v['ky'])) . '">Kỳ ' . esc_html($v['ky']) . '<time>' . esc_html(goar_time(strtotime($v['d'] . ' 12:00'), 'd/m/Y')) . '</time></a><span>' . esc_html(goar_lot_vl_summary($v)) . '</span><b>' . esc_html(goar_lot_vl_extra($v)) . '</b></li>';
    }
    return '<ol class="goar-lot-past goar-at-vl">' . $html . '</ol>';
}

function goar_lot_vl_nav(string $current): string
{
    $html = '';
    foreach (goar_lot_vl_games() as $game => $g) {
        $html .= '<a class="goar-oval' . ($game === $current ? ' goar-at-active' : '') . '" href="' . esc_url(goar_lot_vl_url($game)) . '"' . ($game === $current ? ' aria-current="page"' : '') . '>' . esc_html($g['name']) . '</a>';
    }
    return '<nav class="goar-roundtags goar-lot-daybar" aria-label="Sản phẩm Vietlott">' . $html . '</nav>';
}

function goar_lot_vl_turns(array $data): string
{
    $prev = $data['prev'] ? '<a rel="prev" href="' . esc_url(goar_lot_vl_url($data['game'], $data['prev']['ky'])) . '">‹ Kỳ ' . esc_html($data['prev']['ky']) . '</a>' : '<span></span>';
    $next = $data['next'] ? '<a rel="next" href="' . esc_url(goar_lot_vl_url($data['game'], $data['next']['ky'])) . '">Kỳ ' . esc_html($data['next']['ky']) . ' ›</a>' : '<span></span>';
    return '<nav class="goar-lot-turns" aria-label="Chọn kỳ">' . $prev . '<a href="' . esc_url(goar_lot_vl_url($data['game'])) . '">Kỳ mới nhất</a>' . $next . '</nav>';
}

function goar_lot_days(string $region, string $current, int $n = 10): string
{
    $html = '';
    foreach (array_slice(goar_lot_region_draws($region, 60), 0, $n) as $d) {
        $html .= '<a class="goar-oval' . ($d['d'] === $current ? ' goar-at-active' : '') . '" href="' . esc_url(goar_lottery_url($region, $d['d'])) . '"' . ($d['d'] === $current ? ' aria-current="page"' : '') . '>'
            . esc_html(goar_lot_weekdays()[$d['w']]['short'] ?? '') . ' ' . esc_html(goar_time(strtotime($d['d'] . ' 12:00'), 'd/m')) . '</a>';
    }
    return '<nav class="goar-roundtags goar-lot-daybar" aria-label="Các ngày quay gần đây">' . $html . '</nav>';
}

function goar_lot_today_stations(): string
{
    $weekday = goar_lot_date_weekday(goar_lot_today());
    $rows = array();
    foreach (goar_lot_regions() as $id => $r) {
        $links = array();
        foreach (goar_lot_schedule($id, $weekday) as $slug) {
            $links[] = '<a href="' . esc_url(goar_lottery_url($slug)) . '">' . esc_html(goar_lot_province($slug)['name']) . '</a>';
        }
        $rows[$r['start']] = array(goar_lottery_url($id), $r['name'], implode(', ', $links));
    }
    $games = array();
    foreach (goar_lot_vl_games() as $g) {
        if (isset($g['times']) && in_array($weekday, $g['days'], true)) {
            foreach ($g['times'] as $time) {
                $games[$time][] = $g['name'];
            }
        }
    }
    foreach ($games as $time => $names) {
        $rows[$time] = array(goar_lot_vl_url(), 'Vietlott', esc_html(implode(', ', $names)));
    }
    ksort($rows);
    $html = '';
    foreach ($rows as $time => [$url, $name, $detail]) {
        $html .= '<li><b>' . esc_html($time) . '</b><span><a href="' . esc_url($url) . '">' . esc_html($name) . '</a><small>' . $detail . '</small></span></li>';
    }
    return '<ul class="goar-lot-today">' . $html . '</ul>';
}

function goar_lot_provinces_nav(string $view = 'lottery'): string
{
    $html = '';
    foreach (goar_lot_regions() as $id => $r) {
        $links = '';
        foreach (goar_lot_region_provinces($id) as $slug => $p) {
            $links .= '<li><a href="' . esc_url(goar_lottery_url($slug, '', $view)) . '">' . esc_html($p['name']) . '</a></li>';
        }
        $html .= '<div><h3>' . esc_html($r['name']) . '</h3><ul>' . $links . '</ul></div>';
    }
    return '<div class="goar-lot-provinces">' . $html . '</div>';
}

function goar_lot_side(): string
{
    return goar_card('Quay hôm nay', goar_lot_today_stations())
        . goar_card('Công cụ', '<ul class="goar-lot-helpers"><li><a href="' . esc_url(goar_url('ticket')) . '">' . goar_icon('scan') . 'Dò vé số</a></li><li><a href="' . esc_url(goar_url('lotstats')) . '">' . goar_icon('grid') . 'Thống kê</a></li><li><a href="' . esc_url(goar_lottery_url('vietlott')) . '">' . goar_icon('ticket') . 'Vietlott</a></li></ul>');
}

add_action('wp_enqueue_scripts', function () {
    if (in_array(goar_ctx()['view'], array('home', 'lottery', 'lotstats', 'ticket'), true)) {
        wp_enqueue_style('goar-lottery', goar_asset_url('css/lottery.css'), array('goar-app'), null);
        wp_enqueue_script('goar-lottery', goar_asset_url('js/lottery.js'), array('goar-app'), null, array('in_footer' => true, 'strategy' => 'defer'));
    }
}, 21);

add_action('rest_api_init', function () {
    register_rest_route('goar/v1', '/lottery', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => array(
            'r' => array('type' => 'string', 'enum' => array('mb', 'mt', 'mn'), 'required' => true),
            'full' => array('type' => 'boolean', 'default' => false),
        ),
        'callback' => function (WP_REST_Request $request) {
            $draw = goar_lot_region_draws($request['r'], 1)[0] ?? null;
            if (!$draw) {
                return new WP_Error('goar_lottery', 'Chưa có kết quả.', array('status' => 503));
            }
            $response = rest_ensure_response(array('html' => goar_lot_card($draw, (bool) $request['full']), 'running' => $draw['d'] === goar_lot_today() && !goar_lot_draw_complete($draw)));
            $response->header('Cache-Control', 'public, max-age=5');
            return $response;
        },
    ));
});

function goar_lot_sitemap_urls(): array
{
    $targets = array_merge(array_keys(goar_lot_regions()), array('vietlott'), array_keys(goar_lot_provinces()));
    return array_merge(array_map('goar_lottery_url', $targets), array_map('goar_lot_vl_url', array_keys(goar_lot_vl_games())));
}

add_filter('rank_math/sitemap/providers', function ($providers) {
    if (interface_exists('RankMath\\Sitemap\\Providers\\Provider')) {
        $providers[] = new class () implements \RankMath\Sitemap\Providers\Provider {
            public function handles_type($type)
            {
                return $type === 'xo-so';
            }

            public function get_index_links($max_entries)
            {
                return array(array('loc' => \RankMath\Sitemap\Router::get_base_url('xo-so-sitemap.xml')));
            }

            public function get_sitemap_links($type, $max_entries, $current_page)
            {
                return array_map(fn ($loc) => array('loc' => $loc), goar_lot_sitemap_urls());
            }
        };
    }
    return $providers;
});

add_action('init', function () {
    if (!class_exists('WP_Sitemaps_Provider')) {
        return;
    }
    wp_register_sitemap_provider('xoso', new class () extends WP_Sitemaps_Provider {
        public function __construct()
        {
            $this->name = 'xoso';
            $this->object_type = 'xoso';
        }

        public function get_url_list($page_num, $object_subtype = '')
        {
            return array_map(fn ($loc) => array('loc' => $loc), goar_lot_sitemap_urls());
        }

        public function get_max_num_pages($object_subtype = '')
        {
            return 1;
        }
    });
});
