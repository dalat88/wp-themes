<?php
defined('ABSPATH') || exit;

const S168_REGIONS = array('mb' => array('Miền Bắc', 'XSMB', '18:15'), 'mt' => array('Miền Trung', 'XSMT', '17:15'), 'mn' => array('Miền Nam', 'XSMN', '16:15'));
const S168_PRIZES = array('db' => 'Đặc biệt', 'g1' => 'Giải nhất', 'g2' => 'Giải nhì', 'g3' => 'Giải ba', 'g4' => 'Giải tư', 'g5' => 'Giải năm', 'g6' => 'Giải sáu', 'g7' => 'Giải bảy', 'g8' => 'Giải tám');
const S168_SIZES = array(
    'mb' => array('db' => array(1, 5), 'g1' => array(1, 5), 'g2' => array(2, 5), 'g3' => array(6, 5), 'g4' => array(4, 4), 'g5' => array(6, 4), 'g6' => array(3, 3), 'g7' => array(4, 2)),
    'mn' => array('db' => array(1, 6), 'g1' => array(1, 5), 'g2' => array(1, 5), 'g3' => array(2, 5), 'g4' => array(7, 5), 'g5' => array(1, 4), 'g6' => array(3, 4), 'g7' => array(1, 3), 'g8' => array(1, 2)),
);
const S168_PLACES = array('an-giang' => 'An Giang', 'bac-lieu' => 'Bạc Liêu', 'bac-ninh' => 'Bắc Ninh', 'ben-tre' => 'Bến Tre', 'binh-dinh' => 'Bình Định', 'binh-duong' => 'Bình Dương', 'binh-phuoc' => 'Bình Phước', 'binh-thuan' => 'Bình Thuận', 'ca-mau' => 'Cà Mau', 'can-tho' => 'Cần Thơ', 'da-lat' => 'Đà Lạt', 'lam-dong' => 'Đà Lạt', 'da-nang' => 'Đà Nẵng', 'dak-lak' => 'Đắk Lắk', 'dak-nong' => 'Đắk Nông', 'dong-nai' => 'Đồng Nai', 'dong-thap' => 'Đồng Tháp', 'gia-lai' => 'Gia Lai', 'ha-noi' => 'Hà Nội', 'hai-phong' => 'Hải Phòng', 'hau-giang' => 'Hậu Giang', 'khanh-hoa' => 'Khánh Hoà', 'kien-giang' => 'Kiên Giang', 'kon-tum' => 'Kon Tum', 'long-an' => 'Long An', 'nam-dinh' => 'Nam Định', 'ninh-thuan' => 'Ninh Thuận', 'phu-yen' => 'Phú Yên', 'quang-binh' => 'Quảng Bình', 'quang-nam' => 'Quảng Nam', 'quang-ngai' => 'Quảng Ngãi', 'quang-ninh' => 'Quảng Ninh', 'quang-tri' => 'Quảng Trị', 'soc-trang' => 'Sóc Trăng', 'tay-ninh' => 'Tây Ninh', 'thai-binh' => 'Thái Bình', 'thua-thien-hue' => 'Thừa Thiên Huế', 'tien-giang' => 'Tiền Giang', 'tp-hcm' => 'TP.HCM', 'tra-vinh' => 'Trà Vinh', 'vinh-long' => 'Vĩnh Long', 'vung-tau' => 'Vũng Tàu');

const S168_VIETLOTT = array(
    'power655' => array('Power 6/55', 'Chọn 6 số từ 01 đến 55', 55, 6),
    'mega645' => array('Mega 6/45', 'Chọn 6 số từ 01 đến 45', 45, 6),
    'lotto535' => array('Lotto 5/35', 'Chọn 5 số từ 01 đến 35 và 1 số đặc biệt từ 01 đến 12', 35, 5),
    'max3d' => array('Max 3D', 'Số có ba chữ số từ 000 đến 999', 0, 0),
    'max3dpro' => array('Max 3D Pro', 'Cặp hai số có ba chữ số', 0, 0),
    'keno' => array('Keno', 'Chọn từ 1 đến 10 số trong 80 số', 80, 20),
    'bingo18' => array('Bingo18', 'Ba số từ 1 đến 6', 6, 3),
);

function s168_place(string $id): string
{
    return S168_PLACES[$id] ?? ucwords(str_replace('-', ' ', $id));
}

function s168_lot_draw(string $region, array $row): array
{
    $draw = array('region' => $region, 'day' => (string) ($row['d'] ?? ''), 'state' => (string) ($row['state'] ?? 'complete'), 'boards' => array());
    if ($region === 'mb') {
        $draw['boards'][] = array('id' => (string) ($row['draw_i'] ?? ''), 'name' => s168_place((string) ($row['draw_i'] ?? '')), 'prizes' => (array) ($row['pr'] ?? array()));
        return $draw;
    }
    foreach ((array) ($row['ps'] ?? array()) as $p) {
        $draw['boards'][] = array('id' => (string) $p['i'], 'name' => s168_place((string) $p['i']), 'prizes' => (array) ($p['g'] ?? array()));
    }
    return $draw;
}

function s168_lot_live(string $region): ?array
{
    $feed = S168_Feed::get('lottery/live.json');
    $row = (array) ($feed['data'][$region] ?? array());
    return $row ? s168_lot_draw($region, $row) : null;
}

function s168_lot_history(string $region, int $max = 30): array
{
    $feed = S168_Feed::get("lottery/region/$region.json");
    $rows = array_values((array) ($feed['data']['items'] ?? array()));
    $balls = fn (int $i) => $rows[$i]['pr'] ?? array_column((array) ($rows[$i]['ps'] ?? array()), 'g');
    $rows = array_filter($rows, fn ($i) => !isset($rows[$i + 1]) || $balls($i) !== $balls($i + 1), ARRAY_FILTER_USE_KEY);
    $items = array_map(fn ($row) => s168_lot_draw($region, (array) $row), array_slice($rows, 0, $max));
    $live = s168_lot_live($region);
    if ($live && $live['boards'] && $live['day'] !== '' && (!$items || $live['day'] >= $items[0]['day'])) {
        $items = array_slice(array_merge(array($live), array_values(array_filter($items, fn ($d) => $d['day'] !== $live['day']))), 0, $max);
    }
    return s168_list($items, $feed);
}

function s168_lot_day(string $region, string $day): array
{
    $list = s168_lot_history($region, 365);
    return s168_list(array_values(array_filter($list['items'], fn ($d) => $d['day'] === $day)), $list);
}

function s168_lot_province(string $id, int $max = 30): array
{
    $feed = S168_Feed::get("lottery/province/$id.json");
    $items = array();
    foreach (array_slice((array) ($feed['data']['items'] ?? array()), 0, $max) as $row) {
        $items[] = array('region' => (string) $row['r'], 'day' => (string) $row['d'], 'state' => 'complete', 'boards' => array(array('id' => $id, 'name' => s168_place($id), 'prizes' => (array) ($row['g'] ?? $row['pr'] ?? array()))));
    }
    return s168_list($items, $feed);
}

function s168_lot_tails(array $board): array
{
    $out = array();
    foreach ($board['prizes'] as $key => $numbers) {
        foreach ((array) $numbers as $n) {
            if (preg_match('/^\d{2,}$/', (string) $n)) {
                $out[] = array(substr((string) $n, -2), $key === 'db');
            }
        }
    }
    return $out;
}

function s168_lot_heads(array $board): array
{
    $heads = array_fill(0, 10, array());
    $ends = array_fill(0, 10, array());
    foreach (s168_lot_tails($board) as [$n, $top]) {
        $heads[(int) $n[0]][] = array($n[1], $top);
        $ends[(int) $n[1]][] = array($n[0], $top);
    }
    foreach (array(&$heads, &$ends) as &$set) {
        foreach ($set as &$list) {
            sort($list);
        }
        unset($list);
    }
    unset($set);
    return array('head' => $heads, 'end' => $ends);
}

function s168_lot_stats(string $region, int $draws = 30, string $place = ''): array
{
    $list = $place !== '' ? s168_lot_province($place, $draws) : s168_lot_history($region, $draws);
    $count = $gap = array();
    for ($i = 0; $i < 100; $i++) {
        $count[sprintf('%02d', $i)] = 0;
        $gap[sprintf('%02d', $i)] = null;
    }
    $tops = array();
    foreach ($list['items'] as $i => $draw) {
        foreach ($draw['boards'] as $board) {
            foreach (s168_lot_tails($board) as [$n, $top]) {
                $count[$n]++;
                $gap[$n] ??= $i;
                if ($top) {
                    $tops[] = array('day' => $draw['day'], 'name' => $board['name'], 'number' => (string) ($board['prizes']['db'][0] ?? ''), 'tail' => $n);
                }
            }
        }
    }
    $used = count($list['items']);
    $gap = array_map(fn ($g) => $g ?? $used, $gap);
    $hot = $count;
    arsort($hot);
    $cold = $gap;
    arsort($cold);
    return array('count' => $count, 'gap' => $gap, 'hot' => $hot, 'cold' => $cold, 'tops' => $tops, 'draws' => $used, 'from' => $list['items'][$used - 1]['day'] ?? '', 'to' => $list['items'][0]['day'] ?? '', 'state' => $list['state'], 'at' => $list['at'], 'items' => $count);
}

function s168_lot_calendar(): array
{
    $week = array();
    foreach (array('mb', 'mt', 'mn') as $region) {
        foreach (s168_lot_history($region, 14)['items'] as $draw) {
            $n = (int) s168_time('N', s168_day_ts($draw['day']));
            foreach ($draw['boards'] as $board) {
                $week[$n][$region][$board['id']] = $board['name'];
            }
        }
    }
    ksort($week);
    return $week;
}

function s168_lot_place_url(string $id): string
{
    if (in_array($id, array('ha-noi', 'quang-ninh', 'bac-ninh', 'hai-phong', 'nam-dinh', 'thai-binh'), true)) {
        return s168_url('lot-region', array('mb'));
    }
    return s168_url('lot-province', array($id));
}

function s168_lot_place_link(string $id, string $html): string
{
    $url = s168_lot_place_url($id);
    return $url !== '' ? '<a href="' . esc_url($url) . '">' . $html . '</a>' : $html;
}

function s168_lot_places(): array
{
    $out = array();
    foreach (s168_lot_calendar() as $n => $regions) {
        foreach ($regions as $region => $places) {
            foreach ($places as $id => $name) {
                $out[$region][$id] ??= array('name' => $name, 'days' => array());
                $out[$region][$id]['days'][] = $n;
            }
        }
    }
    return $out;
}

function s168_next_draw(array $times, array $weekdays = array()): int
{
    for ($i = 0; $i < 8; $i++) {
        $day = s168_day($i);
        if ($weekdays && !in_array((int) s168_time('N', s168_day_ts($day)), $weekdays, true)) {
            continue;
        }
        foreach ($times as $time) {
            $ts = (new DateTimeImmutable($day . ' ' . $time, s168_zone()))->getTimestamp();
            if ($ts > time()) {
                return $ts;
            }
        }
    }
    return 0;
}

function s168_region_next(string $region): int
{
    return s168_next_draw(array(S168_REGIONS[$region][2]));
}

function s168_countdown(int $ts, string $label): string
{
    $left = max(0, $ts - time());
    $html = '';
    foreach (array('giờ' => intdiv($left, 3600), 'phút' => intdiv($left % 3600, 60), 'giây' => $left % 60) as $unit => $n) {
        $html .= '<span class="s168-quantity-cell"><b data-unit>' . sprintf('%02d', $n) . '</b><small>' . $unit . '</small></span>';
    }
    return $ts ? '<div class="s168-quantity" data-until="' . $ts . '"><span class="s168-quantity-label">' . esc_html($label) . ' <time datetime="' . esc_attr(s168_time('c', $ts)) . '">' . esc_html(s168_time('H:i', $ts) . ' ' . mb_strtolower(s168_day_label(s168_time('Y-m-d', $ts)))) . '</time></span><span class="s168-quantity-cells" aria-hidden="true">' . $html . '</span></div>' : '';
}

function s168_vl(string $game, int $max = 30): array
{
    $feed = S168_Feed::get("lottery/vietlott/$game.json");
    $items = array();
    foreach (array_slice((array) ($feed['data']['items'] ?? array()), 0, $max) as $row) {
        $items[] = s168_vl_row($game, (array) $row);
    }
    $plan = (array) ($feed['data']['schedule'] ?? array());
    $next = !empty($plan['times']) ? s168_next_draw((array) $plan['times'], array_map('intval', (array) $plan['weekdays'])) : s168_vl_quick($plan, $feed['data']['items'][0] ?? array());
    return s168_list($items, $feed) + array('game' => $game, 'name' => S168_VIETLOTT[$game][0], 'plan' => $plan, 'next' => $next);
}

function s168_vl_quick(array $plan, array $last): int
{
    if (empty($plan['every_minutes']) || empty($plan['first'])) {
        return 0;
    }
    $step = (int) $plan['every_minutes'] * 60;
    $start = (new DateTimeImmutable(s168_day() . ' ' . $plan['first'], s168_zone()))->getTimestamp();
    $end = (new DateTimeImmutable(s168_day() . ' ' . $plan['last'], s168_zone()))->getTimestamp();
    if (time() >= $end) {
        return $start + DAY_IN_SECONDS;
    }
    return time() < $start ? $start : $start + (int) ceil((time() + 1 - $start) / $step) * $step;
}

function s168_vl_pots(array $row): array
{
    $sum = fn ($v) => (float) preg_replace('/\D/', '', (string) $v);
    if (isset($row['jackpot_1'])) {
        return $sum($row['jackpot_1']) > 0 ? array_values(array_filter(array($row['jackpot_1'], $row['jackpot_2'] ?? 0), fn ($v) => $sum($v) > 0)) : array();
    }
    return $sum($row['jackpot'] ?? 0) > 0 ? array($row['jackpot']) : array();
}

function s168_pot_note(array $draw): string
{
    $floor = array('power655' => array(30000000000, 3000000000), 'mega645' => array(12000000000))[$draw['game']] ?? array();
    $names = array();
    foreach ($draw['jackpots'] as $i => $v) {
        if (isset($floor[$i]) && (float) preg_replace('/\D/', '', (string) $v) < $floor[$i]) {
            $names[] = 'Jackpot' . (count($floor) > 1 ? ' ' . ($i + 1) : '');
        }
    }
    return $names ? '<p class="s168-pointer">' . implode(', ', $names) . ' có nhiều vé cùng trúng. Số tiền ghi ở đây là phần của mỗi vé.</p>' : '';
}

function s168_vl_row(string $game, array $row): array
{
    return array(
        'game' => $game, 'ky' => (string) ($row['ky'] ?? ''), 'day' => (string) ($row['d'] ?? ''), 'numbers' => array_map('strval', (array) ($row['numbers'] ?? array())), 'special' => (string) ($row['special'] ?? ''),
        'jackpots' => s168_vl_pots($row),
        'sets' => (array) ($row['pr'] ?? array()), 'stats' => (array) ($row['stats'] ?? array()), 'total' => $row['total'] ?? null, 'size' => (string) ($row['size'] ?? ''), 'prizes' => (array) ($row['prizes'] ?? array()),
        'url' => s168_url('vl-draw', array($game, (string) ($row['ky'] ?? ''))),
    );
}

function s168_sets(array $sets): string
{
    $html = '';
    foreach (array('db' => 'Đặc biệt', 'g1' => 'Giải nhất', 'g2' => 'Giải nhì', 'g3' => 'Giải ba') as $key => $name) {
        if (!empty($sets[$key])) {
            $html .= '<tr class="s168-set-' . $key . '"><th scope="row">' . $name . '</th><td>' . implode('', array_map(fn ($n) => '<span>' . esc_html((string) $n) . '</span>', (array) $sets[$key])) . '</td></tr>';
        }
    }
    return '<table class="s168-sets"><tbody>' . $html . '</tbody></table>';
}

function s168_prizes(string $region, array $board): string
{
    $html = '';
    $sizes = S168_SIZES[$region === 'mb' ? 'mb' : 'mn'];
    $keys = array_keys($sizes);
    foreach ($region === 'mb' ? $keys : array_reverse($keys) as $key) {
        $cells = '';
        [$many, $digits] = $sizes[$key];
        for ($i = 0; $i < $many; $i++) {
            $n = (string) ($board['prizes'][$key][$i] ?? '');
            $cells .= preg_match('/^\d+$/', $n) ? '<span>' . esc_html($n) . '</span>' : '<span class="s168-delaying" aria-label="Chưa quay">' . str_repeat('•', $digits) . '</span>';
        }
        $html .= '<tr class="s168-prize-' . $key . '"><th scope="row">' . S168_PRIZES[$key] . '</th><td><div class="s168-prize-set s168-prize-' . $many . '">' . $cells . '</div></td></tr>';
    }
    return '<table class="s168-prizes"><tbody>' . $html . '</tbody></table>';
}

function s168_prizes_wide(array $draw): string
{
    $head = '';
    foreach ($draw['boards'] as $b) {
        $head .= '<th scope="col">' . s168_lot_place_link((string) $b['id'], esc_html($b['name'])) . '</th>';
    }
    $html = '';
    foreach (array_reverse(array_keys(S168_SIZES['mn'])) as $key) {
        [$many, $digits] = S168_SIZES['mn'][$key];
        $html .= '<tr class="s168-prize-' . $key . '"><th scope="row">' . S168_PRIZES[$key] . '</th>';
        foreach ($draw['boards'] as $b) {
            $cells = '';
            for ($i = 0; $i < $many; $i++) {
                $n = (string) ($b['prizes'][$key][$i] ?? '');
                $cells .= preg_match('/^\d+$/', $n) ? '<span>' . esc_html($n) . '</span>' : '<span class="s168-delaying" aria-label="Chưa quay">' . str_repeat('•', $digits) . '</span>';
            }
            $html .= '<td>' . $cells . '</td>';
        }
        $html .= '</tr>';
    }
    return '<div class="s168-overflow"><table class="s168-prizes s168-prizes-wide"><thead><tr><th scope="col">Giải</th>' . $head . '</tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function s168_tails(array $board): string
{
    $sets = s168_lot_heads($board);
    $html = '';
    for ($i = 0; $i < 10; $i++) {
        $cell = fn (array $list) => $list ? implode(' ', array_map(fn ($x) => $x[1] ? '<b>' . $x[0] . '</b>' : $x[0], $list)) : '<i>–</i>';
        $html .= '<tr><th scope="row">' . $i . '</th><td>' . $cell($sets['head'][$i]) . '</td><td>' . $cell($sets['end'][$i]) . '</td></tr>';
    }
    return '<table class="s168-tails"><thead><tr><th scope="col">Số</th><th scope="col">Đầu</th><th scope="col">Đuôi</th></tr></thead><tbody>' . $html . '</tbody></table>';
}

function s168_heat(array $count, string $word = 'lần'): string
{
    $max = max(1, max($count ?: array(1)));
    $html = '';
    foreach ($count as $n => $k) {
        $html .= '<li class="s168-heat-' . (int) ceil(5 * $k / $max) . '"><b>' . esc_html((string) $n) . '</b><span>' . (int) $k . '<span class="s168-sr"> ' . esc_html($word) . '</span></span></li>';
    }
    return '<ol class="s168-heat">' . $html . '</ol>';
}
