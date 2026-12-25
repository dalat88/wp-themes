<?php
defined('ABSPATH') || exit;

const S208_MARKETS = array(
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

function s208_od_note(): string
{
    return '<p class="s208-ratesbox-note"><b>18+</b> Giá thập phân để tham khảo, không phải lời mời đặt cược. Trang không nhận cược và không dẫn tới nơi nhận cược.</p>';
}

function s208_od_sign(string $line, bool $turn = false): string
{
    $n = (float) $line * ($turn ? -1 : 1);
    return ($n > 0 ? '+' : '') . rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
}

function s208_od_line(string $market, string $line): string
{
    return str_ends_with($market, 'ah') ? s208_od_sign($line) : ltrim(s208_od_sign($line), '+');
}

function s208_od_join(array $e, array $row = array()): array
{
    if (!$row) {
        $row = (array) (S208_Feed::get(s208_fb_path('odds', s208_time('Y-m-d', (int) $e['ts'])))['data']['odds'][$e['id']] ?? array());
    }
    $kept = s208_price_kept((int) $e['id']);
    $book = $kept['book'] ?? array();
    $first = $kept['trail'][0]['p'] ?? array();
    $now = array_filter(array_diff_key($book, array('cs' => 1, 'src' => 1, 'ah_all' => 1, 'ou_all' => 1)) + ($row['now'] ?? array()));
    $now = !empty($row['now']['mw']) ? array('mw' => $row['now']['mw']) + $now : $now;
    $open = array_filter($first + ($row['open'] ?? array()));
    $open = !empty($row['open']['mw']) ? array('mw' => $row['open']['mw']) + $open : $open;
    $src = count($book['src'] ?? array()) >= count($row['src'] ?? array()) ? ($book['src'] ?? array()) : ($row['src'] ?? array());
    return array('od' => $now, 'open' => $open, 'cs' => ($book['cs'] ?? array()) ?: ($row['cs'] ?? array()), 'src' => $src, 'trail' => $kept['trail'] ?? array(), 'chance' => s208_od_chance($now['mw'] ?? array()), 'near' => array_intersect_key($book, array('ah_all' => 1, 'ou_all' => 1)), 'priced' => (int) ($kept['at'] ?? 0)) + $e;
}

function s208_od_day(string $day, int $deep = 0, bool $open = true): array
{
    S208_Feed::many(array(s208_fb_path('fixtures', $day), s208_fb_path('odds', $day)));
    $list = s208_fb_day($day);
    $feed = S208_Feed::get(s208_fb_path('odds', $day));
    $rows = (array) ($feed['data']['odds'] ?? array());
    $items = array_values(array_filter($list['items'], fn ($e) => isset($rows[$e['id']]) && (!$open || $e['state'] === 'ns')));
    $top = array_flip(S208_SITE['top_leagues']);
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot'], $a['ts']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot'], $b['ts']));
    if ($deep) {
        S208_Feed::many(array_map('s208_od_path', array_filter(array_slice($items, 0, $deep), fn ($e) => !is_file(s208_price_file((int) $e['id'])))));
    }
    $items = array_map(fn ($e) => s208_od_join($e, (array) $rows[$e['id']]), $items);
    return s208_list($items, $feed['state'] === 'ok' ? $list : $feed);
}

function s208_od_path(array $e): string
{
    return 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json';
}

function s208_od_next(int $max = 12, int $deep = 8): array
{
    $list = s208_od_day(s208_day(), $deep);
    if (count($list['items']) < $max) {
        $more = s208_od_day(s208_day(1), $deep);
        $list = array('items' => array_merge($list['items'], $more['items'])) + ($list['items'] ? $list : $more);
        $list['state'] = $list['items'] && $list['state'] === 'empty' ? 'ok' : $list['state'];
    }
    return array('items' => array_slice($list['items'], 0, $max)) + $list;
}

function s208_od_live(): array
{
    S208_Feed::many(array('football/odds/live.json', 'football/live.json'));
    $feed = S208_Feed::get('football/odds/live.json');
    $d = $feed['data'];
    $known = array_column(s208_fb_live()['items'], null, 'id');
    $leagues = $teams = array();
    foreach ((array) ($d['leagues'] ?? array()) as $row) {
        $leagues[(int) $row[0]] = s208_fb_league_of($row);
    }
    foreach ((array) ($d['teams'] ?? array()) as $row) {
        $teams[(int) $row[0]] = $row;
    }
    $codes = array('First Half' => '1H', 'Second Half' => '2H', 'Halftime' => 'HT', 'Extra Time' => 'ET', 'Break Time' => 'BT', 'Penalty In Progress' => 'P');
    $before = (array) (S208_Feed::get(s208_fb_path('odds', s208_day()))['data']['odds'] ?? array());
    $items = array();
    foreach (s208_rows((array) ($d['schema']['fixture_index'] ?? array()), $d['fixture_index'] ?? array()) as $f) {
        $id = (int) $f['fid'];
        $row = $d['odds'][$id] ?? array();
        if (!empty($f['finished']) || empty($row['now'])) {
            continue;
        }
        $e = $known[$id] ?? s208_fb_event(array('id' => $id, 'ts' => time() - 60 * (int) $f['elapsed'], 'lg' => $f['lg'], 'ss' => $f['ss'], 'h' => $f['h'], 'a' => $f['a'], 'gh' => $f['hg'], 'ga' => $f['ag'], 'sts' => $codes[$f['status']] ?? 'LIVE', 'el' => $f['elapsed']), $teams, $leagues[(int) $f['lg']] ?? s208_fb_league_of(array($f['lg'], 'Giải ' . $f['lg'])));
        $pre = s208_od_join($e, (array) ($before[$id] ?? array()));
        $items[] = array('od' => $row['now'], 'open' => array_intersect_key($pre['od'], $row['now']), 'run' => (array) $row['trail'], 'shut' => !empty($f['blocked']) || !empty($f['stopped']), 'min' => (int) $f['elapsed'], 'chance' => s208_od_chance($row['now']['mw'] ?? array()), 'src' => $pre['src'], 'cs' => $pre['cs'], 'trail' => $pre['trail']) + $e;
    }
    $top = array_flip(S208_SITE['top_leagues']);
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot'], -$a['min']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot'], -$b['min']));
    return s208_list($items, $feed);
}

function s208_od_price(string $price, string $was = ''): string
{
    if ($price === '') {
        return '<b class="s208-cost s208-cost-none">–</b>';
    }
    $turn = is_numeric($was) ? (float) $price <=> (float) $was : 0;
    return '<b class="s208-cost' . ($turn > 0 ? ' s208-cost-up' : ($turn < 0 ? ' s208-cost-down' : '')) . '" data-price="' . esc_attr($price) . '">' . esc_html($price) . '</b>' . ($turn ? '<span class="s208-sr">' . ($turn > 0 ? ' tăng từ ' : ' giảm từ ') . esc_html($was) . '</span>' : '');
}

function s208_od_sides(string $market, array $now): array
{
    [, $names, $line] = S208_MARKETS[$market];
    $out = array();
    foreach ($names as $i => $name) {
        $mark = !$line ? $name : (str_ends_with($market, 'ah') ? s208_od_sign((string) $now[0], $i === 1) : $name . ' ' . s208_od_line($market, (string) $now[0]));
        $out[] = array($mark, (string) ($now[$line ? $i + 1 : $i] ?? ''));
    }
    return $out;
}

function s208_od_cell(string $market, array $e): string
{
    [$title, , $line] = S208_MARKETS[$market];
    $now = $e['od'][$market] ?? array();
    if (!$now) {
        return '<div class="s208-ratesbox-cell s208-ratesbox-blank"><span class="s208-ratesbox-label">' . esc_html($title) . '</span><span class="s208-zero">chưa có</span></div>';
    }
    $was = $e['open'][$market] ?? array();
    $same = !$line || ($was[0] ?? null) === $now[0];
    $html = '';
    foreach (s208_od_sides($market, $now) as $i => [$name, $price]) {
        $html .= '<span class="s208-ratesbox-side"><i>' . esc_html($name) . '</i>' . s208_od_price($price, $same ? (string) ($was[$line ? $i + 1 : $i] ?? '') : '') . '</span>';
    }
    return '<div class="s208-ratesbox-cell"><span class="s208-ratesbox-label">' . esc_html($title) . '</span>' . $html . '</div>';
}

function s208_od_teams(array $e): string
{
    $score = fn (string $side) => $e[$side]['score'] !== '' ? '<b class="s208-ratesbox-goals">' . esc_html((string) $e[$side]['score']) . '</b>' : '';
    $inner = '<time datetime="' . esc_attr(s208_time('c', (int) $e['ts'])) . '">' . esc_html($e['state'] === 'ns' ? s208_time(s208_time('Y-m-d', (int) $e['ts']) === s208_day() ? 'H:i' : 'H:i, d/m', (int) $e['ts']) : $e['label']) . '</time><span class="s208-ratesbox-team">' . s208_logo($e['home'], 20) . '<span>' . esc_html($e['home']['name']) . '</span>' . $score('home') . '</span><span class="s208-ratesbox-team">' . s208_logo($e['away'], 20) . '<span>' . esc_html($e['away']['name']) . '</span>' . $score('away') . '</span>';
    return $e['url'] !== '' ? '<a class="s208-ratesbox-match" href="' . esc_url($e['url']) . '">' . $inner . '</a>' : '<div class="s208-ratesbox-match">' . $inner . '</div>';
}

function s208_od_row(array $e, array $markets): string
{
    return '<div class="s208-ratesbox-row s208-is-' . esc_attr($e['state']) . (!empty($e['shut']) ? ' s208-ratesbox-shut' : '') . '"' . s208_event_attrs($e) . '>' . s208_od_teams($e) . implode('', array_map(fn ($m) => s208_od_cell($m, $e), $markets)) . '</div>';
}

function s208_od_formats(): string
{
    $html = '';
    foreach (array('dec' => 'Thập phân', 'hk' => 'Hồng Kông', 'my' => 'Malaysia', 'id' => 'Indonesia') as $key => $name) {
        $html .= '<button type="button" data-odds-format="' . $key . '" aria-pressed="' . ($key === 'dec' ? 'true' : 'false') . '">' . $name . '</button>';
    }
    return '<div class="s208-ratesbox-formats" role="group" aria-label="Cách viết giá">' . $html . '</div>';
}

function s208_od_board(array $list, array $markets, string $empty, int $groups = 0, bool $tools = true): string
{
    if (!$list['items']) {
        return s208_state($list, $empty);
    }
    $html = '';
    $sets = s208_event_groups($list['items']);
    $open = $groups ?: (count($list['items']) > 60 ? 12 : count($sets));
    $sets = $groups ? array_slice($sets, 0, $groups) : $sets;
    foreach ($sets as $i => $group) {
        $html .= $i === $open ? '<details class="s208-ratesbox-rest" data-rest><summary>Xem thêm ' . (count($sets) - $open) . ' giải</summary>' : '';
        usort($group['items'], fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $html .= '<section class="s208-family" data-group>' . s208_group_head($group) . '<div class="s208-ratesbox-list">' . implode('', array_map(fn ($e) => s208_od_row($e, $markets), $group['items'])) . '</div></section>';
    }
    $html .= count($sets) > $open ? '</details>' : '';
    $find = '<label class="s208-finder-find">' . s208_icon('search', 18) . '<span class="s208-sr">Tìm đội hoặc giải</span><input type="search" data-find-input placeholder="Tìm đội hoặc giải" autocomplete="off"></label>';
    return '<div class="s208-scoreboard s208-ratesbox-board s208-ratesbox-of-' . count($markets) . '" data-board>' . ($tools ? '<div class="s208-ratesbox-tools">' . $find . s208_od_formats() . '</div>' : '') . s208_state($list, '') . $html . '<p class="s208-scoreboard-none" data-none hidden>Không có trận nào khớp.</p></div>';
}

function s208_od_scores(array $cs, int $max = 0): array
{
    $sum = array_sum(array_map(fn ($o) => 1 / (float) $o, $cs));
    $out = array_map(fn ($o) => 100 / (float) $o / $sum, $cs);
    arsort($out);
    return $max ? array_slice($out, 0, $max, true) : $out;
}

function s208_od_matrix(array $e, int $size = 5): string
{
    $set = $e['cs'] ? s208_od_scores($e['cs']) : array();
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
            $body .= $p === null ? '<td class="s208-level-0">–</td>' : '<td class="s208-level-' . max(1, (int) ceil(5 * $p / $top)) . '"><b>' . $a . '-' . $b . '</b><small>' . s208_number($p, 1) . '%</small></td>';
        }
        $body .= '</tr>';
    }
    return '<div class="s208-glide"><table class="s208-matrix"><caption>Hàng ngang là bàn của ' . esc_html($e['home']['name']) . ', cột dọc là bàn của ' . esc_html($e['away']['name']) . '</caption><thead><tr><th scope="col"><span class="s208-sr">Bàn thắng</span></th>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}

function s208_od_best(array $rows, int $i): float
{
    return max(array(0, ...array_map(fn ($r) => (float) ($r[$i] ?? 0), $rows)));
}

function s208_od_sources(array $e): string
{
    $sets = array_values(array_filter($e['src'], fn ($s) => !empty($s['mw'])));
    if (count($sets) < 2) {
        return '';
    }
    $rows = array();
    foreach ($sets as $i => $s) {
        $cells = array('Nguồn ' . ($i + 1));
        foreach ($s['mw'] as $k => $price) {
            $best = (float) $price >= s208_od_best(array_column($sets, 'mw'), $k);
            $cells[] = '<b class="s208-cost' . ($best ? ' s208-cost-best' : '') . '" data-price="' . esc_attr($price) . '">' . esc_html($price) . '</b>';
        }
        $ou = $s['ou'] ?? array();
        $cells[] = $ou ? '<span class="s208-ratesbox-line">' . esc_html(s208_od_line('ou', $ou[0])) . '</span> ' . s208_od_price($ou[1]) . ' / ' . s208_od_price($ou[2]) : '–';
        $rows[] = $cells;
    }
    return s208_table(array('Nguồn giá', '1', 'X', '2', 'Tài xỉu'), $rows, 's208-ratesbox-sources');
}

function s208_od_line_path(array $points, int $w, int $h, float $low, float $high): string
{
    $path = '';
    $n = max(1, count($points) - 1);
    foreach ($points as $i => $v) {
        $path .= ($i ? ' L' : 'M') . round($i * $w / $n, 1) . ' ' . round($h - ($v - $low) * $h / max(.1, $high - $low), 1);
    }
    return $path;
}

function s208_od_chart(array $e, string $from = 'trail'): string
{
    $steps = array_values(array_filter($e[$from] ?? array(), fn ($t) => !empty($t['p']['mw'])));
    if (count($steps) < 3) {
        return '';
    }
    $sets = array(array(), array(), array());
    foreach ($steps as $t) {
        foreach (s208_od_chance($t['p']['mw']) as $i => $p) {
            $sets[$i][] = $p;
        }
    }
    $low = max(0, floor(min(array_map('min', $sets)) / 5) * 5 - 5);
    $high = min(100, ceil(max(array_map('max', $sets)) / 5) * 5 + 5);
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<path class="s208-chart-' . $side . '" d="' . s208_od_line_path($sets[$i], 600, 180, $low, $high) . '" fill="none" stroke-width="3" stroke-linejoin="round"/>';
    }
    $mark = fn (array $t) => isset($t['m']) ? "phút {$t['m']}" : s208_time('H:i d/m', (int) $t['t']);
    $last = end($steps);
    $keys = '';
    foreach (array('home' => $e['home']['name'], 'draw' => 'Hoà', 'away' => $e['away']['name']) as $side => $name) {
        $keys .= '<li class="s208-chart-key-' . $side . '">' . esc_html($name) . ' <b>' . round(end($sets[array('home' => 0, 'draw' => 1, 'away' => 2)[$side]])) . '%</b></li>';
    }
    return '<figure class="s208-chart"><svg viewBox="0 0 600 180" role="img" aria-label="' . esc_attr('Xác suất thắng hoà thua từ ' . $mark($steps[0]) . ' đến ' . $mark($last)) . '" preserveAspectRatio="none">' . $html . '</svg><figcaption><span>' . esc_html($mark($steps[0])) . '</span><ul>' . $keys . '</ul><span>' . esc_html($mark($last)) . '</span></figcaption></figure>';
}

function s208_od_ladder(array $e, string $market): string
{
    $near = $e['near'][$market . '_all'] ?? array();
    if (count($near) < 2) {
        return '';
    }
    $rows = array();
    foreach ($near as $set) {
        $sides = s208_od_sides($market, $set);
        $here = $set[0] === ($e['od'][$market][0] ?? '') ? ' <small>mốc chính</small>' : '';
        $rows[] = array(esc_html(s208_od_line($market, $set[0])) . $here, '<b class="s208-cost" data-price="' . esc_attr($sides[0][1]) . '">' . esc_html($sides[0][1]) . '</b>', '<b class="s208-cost" data-price="' . esc_attr($sides[1][1]) . '">' . esc_html($sides[1][1]) . '</b>');
    }
    return s208_table(array('Mốc ' . s208_small_first(S208_MARKETS[$market][0]), S208_MARKETS[$market][1][0], S208_MARKETS[$market][1][1]), $rows, 's208-ratesbox-ladder');
}

function s208_od_sheet(array $e, array $markets = array()): string
{
    $cells = '';
    foreach ($markets ?: array_keys(S208_MARKETS) as $market) {
        $cells .= empty($e['od'][$market]) ? '' : s208_od_cell($market, $e);
    }
    return $cells === '' ? '' : '<div class="s208-ratesbox-sheet">' . $cells . '</div>';
}

function s208_od_live_card(array $e): string
{
    $was = $e['open']['mw'] ?? array();
    return '<article class="s208-run' . ($e['shut'] ? ' s208-ratesbox-shut' : '') . '"' . s208_event_attrs($e) . '>' . s208_od_teams($e) . ($e['shut'] ? '<p class="s208-clue">Nguồn đang tạm khoá giá của trận này.</p>' : '') . s208_od_sheet($e, array('mw', 'ah', 'ou', 'btts')) . s208_od_chart($e, 'run') . ($was ? '<p class="s208-run-pre">Trước trận: ' . esc_html(implode(' / ', $was)) . '</p>' : '') . '</article>';
}

add_action('s208_od_warm', function () {
    $paths = array();
    foreach (array(0, 1) as $day) {
        foreach (s208_od_day(s208_day($day))['items'] as $e) {
            if ($e['ts'] < time() + DAY_IN_SECONDS && $e['priced'] < time() - ($e['ts'] < time() + 3 * HOUR_IN_SECONDS ? 20 * MINUTE_IN_SECONDS : 2 * HOUR_IN_SECONDS)) {
                $paths[] = s208_od_path($e);
            }
        }
    }
    S208_Feed::refresh(array_slice($paths, 0, 32), 15 * MINUTE_IN_SECONDS);
});
add_filter('cron_schedules', fn ($all) => $all + array('s208_half' => array('interval' => 30 * MINUTE_IN_SECONDS, 'display' => 'Nửa giờ một lần')));
add_action('init', function () {
    if (s208_is_active() && !wp_next_scheduled('s208_od_warm')) {
        wp_schedule_event(time() + 5 * MINUTE_IN_SECONDS, 's208_half', 's208_od_warm');
    }
}, 40);
