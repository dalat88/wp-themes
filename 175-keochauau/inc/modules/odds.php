<?php
defined('ABSPATH') || exit;

const S226_MARKETS = array(
    'mw' => array('1X2', array('1', 'X', '2'), false),
    'ah' => array('Chấp', array('Chủ', 'Khách'), true),
    'ou' => array('Tài xỉu', array('Tài', 'Xỉu'), true),
    'btts' => array('Hai đội ghi bàn', array('Có', 'Không'), false),
    'oe' => array('Lẻ chẵn', array('Lẻ', 'Chẵn'), false),
    'h1_mw' => array('1X2 hiệp 1', array('1', 'X', '2'), false),
    'h1_ah' => array('Chấp hiệp 1', array('Chủ', 'Khách'), true),
    'h1_ou' => array('Tài xỉu hiệp 1', array('Tài', 'Xỉu'), true),
    'corner' => array('Phạt góc', array('Tài', 'Xỉu'), true),
    'h1_corner' => array('Góc hiệp 1', array('Tài', 'Xỉu'), true),
    'corner_ah' => array('Chấp góc', array('Chủ', 'Khách'), true),
    'corner_mw' => array('Đội hơn góc', array('1', 'X', '2'), false),
    'card' => array('Thẻ phạt', array('Tài', 'Xỉu'), true),
    'home_ou' => array('Bàn của chủ nhà', array('Tài', 'Xỉu'), true),
    'away_ou' => array('Bàn của đội khách', array('Tài', 'Xỉu'), true),
    'dc' => array('Cơ hội kép', array('1X', '12', 'X2'), false),
);

function s226_od_note(): string
{
    return '<p class="s226-chances-note"><b>18+</b> Giá thập phân để tham khảo, không phải lời mời đặt cược. Trang không nhận cược và không dẫn tới nơi nhận cược.</p>';
}

function s226_od_sign(string $line, bool $turn = false): string
{
    $n = (float) $line * ($turn ? -1 : 1);
    return ($n > 0 ? '+' : '') . rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
}

function s226_od_line(string $market, string $line): string
{
    return str_ends_with($market, 'ah') ? s226_od_sign($line) : ltrim(s226_od_sign($line), '+');
}

function s226_od_join(array $e, array $row = array()): array
{
    if (!$row) {
        $row = (array) (S226_Feed::get(s226_fb_path('odds', s226_time('Y-m-d', (int) $e['ts'])))['data']['odds'][$e['id']] ?? array());
    }
    $kept = s226_price_kept((int) $e['id']);
    $book = $kept['book'] ?? array();
    $first = $kept['trail'][0]['p'] ?? array();
    $now = array_filter(array_diff_key($book, array('cs' => 1, 'src' => 1, 'ah_all' => 1, 'ou_all' => 1)) + ($row['now'] ?? array()));
    $now = !empty($row['now']['mw']) ? array('mw' => $row['now']['mw']) + $now : $now;
    $open = array_filter($first + ($row['open'] ?? array()));
    $open = !empty($row['open']['mw']) ? array('mw' => $row['open']['mw']) + $open : $open;
    $src = count($book['src'] ?? array()) >= count($row['src'] ?? array()) ? ($book['src'] ?? array()) : ($row['src'] ?? array());
    return array('od' => $now, 'open' => $open, 'cs' => ($book['cs'] ?? array()) ?: ($row['cs'] ?? array()), 'src' => $src, 'trail' => $kept['trail'] ?? array(), 'chance' => s226_od_chance($now['mw'] ?? array()), 'near' => array_intersect_key($book, array('ah_all' => 1, 'ou_all' => 1)), 'priced' => (int) ($kept['at'] ?? 0)) + $e;
}

function s226_od_day(string $day, int $deep = 0, bool $open = true): array
{
    S226_Feed::many(array(s226_fb_path('fixtures', $day), s226_fb_path('odds', $day)));
    $list = s226_fb_day($day);
    $feed = S226_Feed::get(s226_fb_path('odds', $day));
    $rows = (array) ($feed['data']['odds'] ?? array());
    $items = array_values(array_filter($list['items'], fn ($e) => isset($rows[$e['id']]) && (!$open || $e['state'] === 'ns')));
    $top = array_flip(S226_SITE['top_leagues']);
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot'], $a['ts']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot'], $b['ts']));
    if ($deep) {
        S226_Feed::many(array_map('s226_od_path', array_filter(array_slice($items, 0, $deep), fn ($e) => !is_file(s226_price_file((int) $e['id'])))));
    }
    $items = array_map(fn ($e) => s226_od_join($e, (array) $rows[$e['id']]), $items);
    return s226_list($items, $feed['state'] === 'ok' ? $list : $feed);
}

function s226_od_path(array $e): string
{
    return 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json';
}

function s226_od_next(int $max = 12, int $deep = 8): array
{
    $list = s226_od_day(s226_day(), $deep);
    if (count($list['items']) < $max) {
        $more = s226_od_day(s226_day(1), $deep);
        $list = array('items' => array_merge($list['items'], $more['items'])) + ($list['items'] ? $list : $more);
        $list['state'] = $list['items'] && $list['state'] === 'empty' ? 'ok' : $list['state'];
    }
    return array('items' => array_slice($list['items'], 0, $max)) + $list;
}

function s226_od_live(): array
{
    S226_Feed::many(array('football/odds/live.json', 'football/live.json'));
    $feed = S226_Feed::get('football/odds/live.json');
    $d = $feed['data'];
    $known = array_column(s226_fb_live()['items'], null, 'id');
    $leagues = $teams = array();
    foreach ((array) ($d['leagues'] ?? array()) as $row) {
        $leagues[(int) $row[0]] = s226_fb_league_of($row);
    }
    foreach ((array) ($d['teams'] ?? array()) as $row) {
        $teams[(int) $row[0]] = $row;
    }
    $codes = array('First Half' => '1H', 'Second Half' => '2H', 'Halftime' => 'HT', 'Extra Time' => 'ET', 'Break Time' => 'BT', 'Penalty In Progress' => 'P');
    $before = (array) (S226_Feed::get(s226_fb_path('odds', s226_day()))['data']['odds'] ?? array());
    $items = array();
    foreach (s226_rows((array) ($d['schema']['fixture_index'] ?? array()), $d['fixture_index'] ?? array()) as $f) {
        $id = (int) $f['fid'];
        $row = $d['odds'][$id] ?? array();
        if (!empty($f['finished']) || empty($row['now'])) {
            continue;
        }
        $e = $known[$id] ?? s226_fb_event(array('id' => $id, 'ts' => time() - 60 * (int) $f['elapsed'], 'lg' => $f['lg'], 'ss' => $f['ss'], 'h' => $f['h'], 'a' => $f['a'], 'gh' => $f['hg'], 'ga' => $f['ag'], 'sts' => $codes[$f['status']] ?? 'LIVE', 'el' => $f['elapsed']), $teams, $leagues[(int) $f['lg']] ?? s226_fb_league_of(array($f['lg'], 'Giải ' . $f['lg'])));
        $pre = s226_od_join($e, (array) ($before[$id] ?? array()));
        $items[] = array('od' => $row['now'], 'open' => array_intersect_key($pre['od'], $row['now']), 'run' => (array) $row['trail'], 'shut' => !empty($f['blocked']) || !empty($f['stopped']), 'min' => (int) $f['elapsed'], 'chance' => s226_od_chance($row['now']['mw'] ?? array()), 'src' => $pre['src'], 'cs' => $pre['cs'], 'trail' => $pre['trail']) + $e;
    }
    $top = array_flip(S226_SITE['top_leagues']);
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot'], -$a['min']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot'], -$b['min']));
    return s226_list($items, $feed);
}

function s226_live_odds(array $e): array
{
    if ($e['state'] !== 'live') {
        return s226_od_join($e);
    }
    $running = array_column(s226_od_live()['items'], null, 'id');
    return $running[$e['id']] ?? array('early' => true) + s226_od_join($e);
}

function s226_od_moves(array $items, int $max = 20): array
{
    $out = array();
    foreach ($items as $e) {
        $was = s226_od_chance($e['open']['mw'] ?? array());
        $now = s226_od_chance($e['od']['mw'] ?? array());
        if (!$was || !$now) {
            continue;
        }
        $diff = array_map(fn ($a, $b) => $b - $a, $was, $now);
        $side = array_keys($diff, max($diff))[0];
        if ($diff[$side] >= .6) {
            $out[] = array('move' => array('side' => $side, 'points' => $diff[$side], 'was' => $was, 'now' => $now)) + $e;
        }
    }
    usort($out, fn ($a, $b) => $b['move']['points'] <=> $a['move']['points']);
    return array_slice($out, 0, $max);
}

function s226_od_price(string $price, string $was = ''): string
{
    if ($price === '') {
        return '<b class="s226-cost s226-cost-none">–</b>';
    }
    $turn = is_numeric($was) ? (float) $price <=> (float) $was : 0;
    return '<b class="s226-cost' . ($turn > 0 ? ' s226-cost-up' : ($turn < 0 ? ' s226-cost-down' : '')) . '" data-price="' . esc_attr($price) . '">' . esc_html($price) . '</b>' . ($turn ? '<span class="s226-sr">' . ($turn > 0 ? ' tăng từ ' : ' giảm từ ') . esc_html($was) . '</span>' : '');
}

function s226_od_sides(string $market, array $now): array
{
    [, $names, $line] = S226_MARKETS[$market];
    $out = array();
    foreach ($names as $i => $name) {
        $mark = !$line ? $name : (str_ends_with($market, 'ah') ? s226_od_sign((string) $now[0], $i === 1) : $name . ' ' . s226_od_line($market, (string) $now[0]));
        $out[] = array($mark, (string) ($now[$line ? $i + 1 : $i] ?? ''));
    }
    return $out;
}

function s226_od_teams(array $e): string
{
    $score = fn (string $side) => $e[$side]['score'] !== '' ? '<b class="s226-chances-goals">' . esc_html((string) $e[$side]['score']) . '</b>' : '';
    $inner = '<time datetime="' . esc_attr(s226_time('c', (int) $e['ts'])) . '">' . esc_html($e['state'] === 'ns' ? s226_time(s226_time('Y-m-d', (int) $e['ts']) === s226_day() ? 'H:i' : 'H:i, d/m', (int) $e['ts']) : $e['label']) . '</time><span class="s226-chances-team">' . s226_logo($e['home'], 20) . '<span>' . esc_html($e['home']['name']) . '</span>' . $score('home') . '</span><span class="s226-chances-team">' . s226_logo($e['away'], 20) . '<span>' . esc_html($e['away']['name']) . '</span>' . $score('away') . '</span>';
    return $e['url'] !== '' ? '<a class="s226-chances-match" href="' . esc_url($e['url']) . '">' . $inner . '</a>' : '<div class="s226-chances-match">' . $inner . '</div>';
}

function s226_od_row(array $e, array $markets): string
{
    return '<div class="s226-chances-row s226-is-' . esc_attr($e['state']) . (!empty($e['shut']) ? ' s226-chances-shut' : '') . '"' . s226_event_attrs($e) . '>' . s226_od_teams($e) . implode('', array_map(fn ($m) => s226_od_cell($m, $e), $markets)) . '</div>';
}

function s226_od_formats(): string
{
    $html = '';
    foreach (array('dec' => 'Thập phân', 'hk' => 'Hồng Kông', 'my' => 'Malaysia', 'id' => 'Indonesia') as $key => $name) {
        $html .= '<button type="button" data-odds-format="' . $key . '" aria-pressed="' . ($key === 'dec' ? 'true' : 'false') . '">' . $name . '</button>';
    }
    return '<div class="s226-chances-formats" role="group" aria-label="Cách viết giá">' . $html . '</div>';
}

function s226_od_board(array $list, array $markets, string $empty, int $groups = 0, bool $tools = true): string
{
    if (!$list['items']) {
        return s226_state($list, $empty);
    }
    $html = '';
    $sets = s226_event_groups($list['items']);
    $open = $groups ?: (count($list['items']) > 60 ? 12 : count($sets));
    $sets = $groups ? array_slice($sets, 0, $groups) : $sets;
    foreach ($sets as $i => $group) {
        $html .= $i === $open ? '<details class="s226-chances-rest" data-rest><summary>Xem thêm ' . (count($sets) - $open) . ' giải</summary>' : '';
        usort($group['items'], fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $html .= '<section class="s226-assembly" data-group>' . s226_group_head($group) . '<div class="s226-chances-list">' . implode('', array_map(fn ($e) => s226_od_row($e, $markets), $group['items'])) . '</div></section>';
    }
    $html .= count($sets) > $open ? '</details>' : '';
    $find = '<label class="s226-narrow-find">' . s226_icon('search', 18) . '<span class="s226-sr">Tìm đội hoặc giải</span><input type="search" data-find-input placeholder="Tìm đội hoặc giải" autocomplete="off"></label>';
    return '<div class="s226-boardbox s226-chances-board s226-chances-of-' . count($markets) . '" data-board>' . ($tools ? '<div class="s226-chances-tools">' . $find . s226_od_formats() . '</div>' : '') . s226_state($list, '') . $html . '<p class="s226-boardbox-none" data-none hidden>Không có trận nào khớp.</p></div>';
}

function s226_od_scores(array $cs, int $max = 0): array
{
    $sum = array_sum(array_map(fn ($o) => 1 / (float) $o, $cs));
    $out = array_map(fn ($o) => 100 / (float) $o / $sum, $cs);
    arsort($out);
    return $max ? array_slice($out, 0, $max, true) : $out;
}

function s226_od_matrix(array $e, int $size = 5): string
{
    $set = $e['cs'] ? s226_od_scores($e['cs']) : array();
    if (count($set) < 8) {
        return '';
    }
    $top = max($set);
    $head = $body = '';
    for ($b = 0; $b < $size; $b++) {
        $head .= '<th scope="col">' . $b . '</th>';
    }
    for ($a = 0; $a < $size; $a++) {
        $body .= '<tr><th scope="row">' . $a . '</th>';
        for ($b = 0; $b < $size; $b++) {
            $p = $set["$a-$b"] ?? null;
            $body .= $p === null ? '<td class="s226-level-0">–</td>' : '<td class="s226-level-' . max(1, (int) ceil(5 * $p / $top)) . '"><b>' . $a . '-' . $b . '</b><small>' . s226_number($p, 1) . '%</small></td>';
        }
        $body .= '</tr>';
    }
    return '<div class="s226-glide"><table class="s226-matrix"><caption>Hàng ngang là bàn của ' . esc_html($e['home']['name']) . ', cột dọc là bàn của ' . esc_html($e['away']['name']) . '</caption><thead><tr><th scope="col"><span class="s226-sr">Bàn thắng</span></th>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s226_od_best(array $rows, int $i): float
{
    return max(array(0, ...array_map(fn ($r) => (float) ($r[$i] ?? 0), $rows)));
}

function s226_od_sources(array $e): string
{
    $sets = array_values(array_filter($e['src'], fn ($s) => !empty($s['mw'])));
    if (count($sets) < 2) {
        return '';
    }
    $rows = array();
    foreach ($sets as $i => $s) {
        $cells = array('Nguồn ' . ($i + 1));
        foreach ($s['mw'] as $k => $price) {
            $best = (float) $price >= s226_od_best(array_column($sets, 'mw'), $k);
            $cells[] = '<b class="s226-cost' . ($best ? ' s226-cost-best' : '') . '" data-price="' . esc_attr($price) . '">' . esc_html($price) . '</b>';
        }
        $ou = $s['ou'] ?? array();
        $cells[] = $ou ? '<span class="s226-chances-line">' . esc_html(s226_od_line('ou', $ou[0])) . '</span> ' . s226_od_price($ou[1]) . ' / ' . s226_od_price($ou[2]) : '–';
        $rows[] = $cells;
    }
    return s226_table(array('Nguồn giá', '1', 'X', '2', 'Tài xỉu'), $rows, 's226-chances-sources');
}

function s226_od_line_path(array $points, int $w, int $h, float $low, float $high): string
{
    $path = '';
    $n = max(1, count($points) - 1);
    foreach ($points as $i => $v) {
        $path .= ($i ? ' L' : 'M') . round($i * $w / $n, 1) . ' ' . round($h - ($v - $low) * $h / max(.1, $high - $low), 1);
    }
    return $path;
}

function s226_od_chart(array $e, string $from = 'trail'): string
{
    $steps = array_values(array_filter($e[$from] ?? array(), fn ($t) => !empty($t['p']['mw'])));
    if (count($steps) < 3) {
        return '';
    }
    $sets = array(array(), array(), array());
    foreach ($steps as $t) {
        foreach (s226_od_chance($t['p']['mw']) as $i => $p) {
            $sets[$i][] = $p;
        }
    }
    $low = max(0, floor(min(array_map('min', $sets)) / 5) * 5 - 5);
    $high = min(100, ceil(max(array_map('max', $sets)) / 5) * 5 + 5);
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<path class="s226-chart-' . $side . '" d="' . s226_od_line_path($sets[$i], 600, 180, $low, $high) . '" fill="none" stroke-width="3" stroke-linejoin="round"/>';
    }
    $mark = fn (array $t) => isset($t['m']) ? "phút {$t['m']}" : s226_time('H:i d/m', (int) $t['t']);
    $last = end($steps);
    $keys = '';
    foreach (array('home' => $e['home']['name'], 'draw' => 'Hoà', 'away' => $e['away']['name']) as $side => $name) {
        $keys .= '<li class="s226-chart-key-' . $side . '">' . esc_html($name) . ' <b>' . round(end($sets[array('home' => 0, 'draw' => 1, 'away' => 2)[$side]])) . '%</b></li>';
    }
    return '<figure class="s226-chart"><svg viewBox="0 0 600 180" role="img" aria-label="' . esc_attr('Xác suất thắng hoà thua từ ' . $mark($steps[0]) . ' đến ' . $mark($last)) . '" preserveAspectRatio="none">' . $html . '</svg><figcaption><span>' . esc_html($mark($steps[0])) . '</span><ul>' . $keys . '</ul><span>' . esc_html($mark($last)) . '</span></figcaption></figure>';
}

function s226_od_ladder(array $e, string $market): string
{
    $near = $e['near'][$market . '_all'] ?? array();
    if (count($near) < 2) {
        return '';
    }
    $rows = array();
    foreach ($near as $set) {
        $sides = s226_od_sides($market, $set);
        $here = $set[0] === ($e['od'][$market][0] ?? '') ? ' <small>mốc chính</small>' : '';
        $rows[] = array(esc_html(s226_od_line($market, $set[0])) . $here, '<b class="s226-cost" data-price="' . esc_attr($sides[0][1]) . '">' . esc_html($sides[0][1]) . '</b>', '<b class="s226-cost" data-price="' . esc_attr($sides[1][1]) . '">' . esc_html($sides[1][1]) . '</b>');
    }
    return s226_table(array('Mốc ' . s226_small_first(S226_MARKETS[$market][0]), S226_MARKETS[$market][1][0], S226_MARKETS[$market][1][1]), $rows, 's226-chances-ladder');
}

function s226_od_sheet(array $e, array $markets = array()): string
{
    $cells = '';
    foreach ($markets ?: array_keys(S226_MARKETS) as $market) {
        $cells .= empty($e['od'][$market]) ? '' : s226_od_cell($market, $e);
    }
    return $cells === '' ? '' : '<div class="s226-chances-sheet">' . $cells . '</div>';
}

function s226_od_live_card(array $e): string
{
    $was = $e['open']['mw'] ?? array();
    return '<article class="s226-run' . ($e['shut'] ? ' s226-chances-shut' : '') . '"' . s226_event_attrs($e) . '>' . s226_od_teams($e) . ($e['shut'] ? '<p class="s226-notehint">Nguồn đang tạm khoá giá của trận này.</p>' : '') . s226_od_sheet($e, array('mw', 'ah', 'ou', 'btts')) . s226_od_chart($e, 'run') . ($was ? '<p class="s226-run-pre">Trước trận: ' . esc_html(implode(' / ', $was)) . '</p>' : '') . '</article>';
}

function s226_fb_odds(string $day): array
{
    $feed = S226_Feed::get(s226_fb_path('odds', $day));
    $items = array();
    foreach ((array) ($feed['data']['odds'] ?? array()) as $id => $row) {
        $mw = array_map('floatval', $row['now']['mw'] ?? array());
        if ($mw) {
            $items[(int) $id] = array('odds' => $mw, 'chance' => s226_od_chance($mw), 'scores' => $row['cs'] ? s226_od_scores($row['cs'], 6) : array());
        }
    }
    return s226_list($items, $feed);
}

add_action('s226_od_warm', function () {
    $paths = array();
    foreach (array(0, 1) as $day) {
        foreach (s226_od_day(s226_day($day))['items'] as $e) {
            if ($e['ts'] < time() + DAY_IN_SECONDS && $e['priced'] < time() - ($e['ts'] < time() + 3 * HOUR_IN_SECONDS ? 20 * MINUTE_IN_SECONDS : 2 * HOUR_IN_SECONDS)) {
                $paths[] = s226_od_path($e);
            }
        }
    }
    S226_Feed::refresh(array_slice($paths, 0, 32), 15 * MINUTE_IN_SECONDS);
});
add_filter('cron_schedules', fn ($all) => $all + array('s226_half' => array('interval' => 30 * MINUTE_IN_SECONDS, 'display' => 'Nửa giờ một lần')));
add_action('init', function () {
    if (s226_is_active() && !wp_next_scheduled('s226_od_warm')) {
        wp_schedule_event(time() + 5 * MINUTE_IN_SECONDS, 's226_half', 's226_od_warm');
    }
}, 40);
