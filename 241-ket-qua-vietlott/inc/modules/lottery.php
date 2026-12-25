<?php
defined('ABSPATH') || exit;

const S167_REGIONS = array('mb' => array('Miền Bắc', 'XSMB', '18:15'), 'mt' => array('Miền Trung', 'XSMT', '17:15'), 'mn' => array('Miền Nam', 'XSMN', '16:15'));

const S167_PLACES = array('an-giang' => 'An Giang', 'bac-lieu' => 'Bạc Liêu', 'bac-ninh' => 'Bắc Ninh', 'ben-tre' => 'Bến Tre', 'binh-dinh' => 'Bình Định', 'binh-duong' => 'Bình Dương', 'binh-phuoc' => 'Bình Phước', 'binh-thuan' => 'Bình Thuận', 'ca-mau' => 'Cà Mau', 'can-tho' => 'Cần Thơ', 'da-lat' => 'Đà Lạt', 'lam-dong' => 'Đà Lạt', 'da-nang' => 'Đà Nẵng', 'dak-lak' => 'Đắk Lắk', 'dak-nong' => 'Đắk Nông', 'dong-nai' => 'Đồng Nai', 'dong-thap' => 'Đồng Tháp', 'gia-lai' => 'Gia Lai', 'ha-noi' => 'Hà Nội', 'hai-phong' => 'Hải Phòng', 'hau-giang' => 'Hậu Giang', 'khanh-hoa' => 'Khánh Hoà', 'kien-giang' => 'Kiên Giang', 'kon-tum' => 'Kon Tum', 'long-an' => 'Long An', 'nam-dinh' => 'Nam Định', 'ninh-thuan' => 'Ninh Thuận', 'phu-yen' => 'Phú Yên', 'quang-binh' => 'Quảng Bình', 'quang-nam' => 'Quảng Nam', 'quang-ngai' => 'Quảng Ngãi', 'quang-ninh' => 'Quảng Ninh', 'quang-tri' => 'Quảng Trị', 'soc-trang' => 'Sóc Trăng', 'tay-ninh' => 'Tây Ninh', 'thai-binh' => 'Thái Bình', 'thua-thien-hue' => 'Thừa Thiên Huế', 'tien-giang' => 'Tiền Giang', 'tp-hcm' => 'TP.HCM', 'tra-vinh' => 'Trà Vinh', 'vinh-long' => 'Vĩnh Long', 'vung-tau' => 'Vũng Tàu');

const S167_VIETLOTT = array(
    'power655' => array('Power 6/55', 'Chọn 6 số từ 01 đến 55', 55, 6),
    'mega645' => array('Mega 6/45', 'Chọn 6 số từ 01 đến 45', 45, 6),
    'lotto535' => array('Lotto 5/35', 'Chọn 5 số từ 01 đến 35 và 1 số đặc biệt từ 01 đến 12', 35, 5),
    'max3d' => array('Max 3D', 'Số có ba chữ số từ 000 đến 999', 0, 0),
    'max3dpro' => array('Max 3D Pro', 'Cặp hai số có ba chữ số', 0, 0),
    'keno' => array('Keno', 'Chọn từ 1 đến 10 số trong 80 số', 80, 20),
    'bingo18' => array('Bingo18', 'Ba số từ 1 đến 6', 6, 3),
);

function s167_place(string $id): string
{
    return S167_PLACES[$id] ?? ucwords(str_replace('-', ' ', $id));
}

function s167_lot_draw(string $region, array $row): array
{
    $draw = array('region' => $region, 'day' => (string) ($row['d'] ?? ''), 'state' => (string) ($row['state'] ?? 'complete'), 'boards' => array());
    if ($region === 'mb') {
        $draw['boards'][] = array('id' => (string) ($row['draw_i'] ?? ''), 'name' => s167_place((string) ($row['draw_i'] ?? '')), 'prizes' => (array) ($row['pr'] ?? array()));
        return $draw;
    }
    foreach ((array) ($row['ps'] ?? array()) as $p) {
        $draw['boards'][] = array('id' => (string) $p['i'], 'name' => s167_place((string) $p['i']), 'prizes' => (array) ($p['g'] ?? array()));
    }
    return $draw;
}

function s167_lot_live(string $region): ?array
{
    $feed = S167_Feed::get('lottery/live.json');
    $row = (array) ($feed['data'][$region] ?? array());
    return $row ? s167_lot_draw($region, $row) : null;
}

function s167_lot_history(string $region, int $max = 30): array
{
    $feed = S167_Feed::get("lottery/region/$region.json");
    $rows = array_values((array) ($feed['data']['items'] ?? array()));
    $balls = fn (int $i) => $rows[$i]['pr'] ?? array_column((array) ($rows[$i]['ps'] ?? array()), 'g');
    $rows = array_filter($rows, fn ($i) => !isset($rows[$i + 1]) || $balls($i) !== $balls($i + 1), ARRAY_FILTER_USE_KEY);
    $items = array_map(fn ($row) => s167_lot_draw($region, (array) $row), array_slice($rows, 0, $max));
    $live = s167_lot_live($region);
    if ($live && $live['boards'] && $live['day'] !== '' && (!$items || $live['day'] >= $items[0]['day'])) {
        $items = array_slice(array_merge(array($live), array_values(array_filter($items, fn ($d) => $d['day'] !== $live['day']))), 0, $max);
    }
    return s167_list($items, $feed);
}

function s167_lot_calendar(): array
{
    $week = array();
    foreach (array('mb', 'mt', 'mn') as $region) {
        foreach (s167_lot_history($region, 14)['items'] as $draw) {
            $n = (int) s167_time('N', s167_day_ts($draw['day']));
            foreach ($draw['boards'] as $board) {
                $week[$n][$region][$board['id']] = $board['name'];
            }
        }
    }
    ksort($week);
    return $week;
}

function s167_lot_place_url(string $id): string
{
    if (in_array($id, array('ha-noi', 'quang-ninh', 'bac-ninh', 'hai-phong', 'nam-dinh', 'thai-binh'), true)) {
        return s167_url('lot-region', array('mb'));
    }
    return s167_url('lot-province', array($id));
}

function s167_lot_place_link(string $id, string $html): string
{
    $url = s167_lot_place_url($id);
    return $url !== '' ? '<a href="' . esc_url($url) . '">' . $html . '</a>' : $html;
}

function s167_next_draw(array $times, array $weekdays = array()): int
{
    for ($i = 0; $i < 8; $i++) {
        $day = s167_day($i);
        if ($weekdays && !in_array((int) s167_time('N', s167_day_ts($day)), $weekdays, true)) {
            continue;
        }
        foreach ($times as $time) {
            $ts = (new DateTimeImmutable($day . ' ' . $time, s167_zone()))->getTimestamp();
            if ($ts > time()) {
                return $ts;
            }
        }
    }
    return 0;
}

function s167_region_next(string $region): int
{
    return s167_next_draw(array(S167_REGIONS[$region][2]));
}

function s167_countdown(int $ts, string $label): string
{
    $left = max(0, $ts - time());
    $html = '';
    foreach (array('giờ' => intdiv($left, 3600), 'phút' => intdiv($left % 3600, 60), 'giây' => $left % 60) as $unit => $n) {
        $html .= '<span class="s167-quantity-cell"><b data-unit>' . sprintf('%02d', $n) . '</b><small>' . $unit . '</small></span>';
    }
    return $ts ? '<div class="s167-quantity" data-until="' . $ts . '"><span class="s167-quantity-label">' . esc_html($label) . ' <time datetime="' . esc_attr(s167_time('c', $ts)) . '">' . esc_html(s167_time('H:i', $ts) . ' ' . mb_strtolower(s167_day_label(s167_time('Y-m-d', $ts)))) . '</time></span><span class="s167-quantity-cells" aria-hidden="true">' . $html . '</span></div>' : '';
}

function s167_vl(string $game, int $max = 30): array
{
    $feed = S167_Feed::get("lottery/vietlott/$game.json");
    $items = array();
    foreach (array_slice((array) ($feed['data']['items'] ?? array()), 0, $max) as $row) {
        $items[] = s167_vl_row($game, (array) $row);
    }
    $plan = (array) ($feed['data']['schedule'] ?? array());
    $next = !empty($plan['times']) ? s167_next_draw((array) $plan['times'], array_map('intval', (array) $plan['weekdays'])) : s167_vl_quick($plan, $feed['data']['items'][0] ?? array());
    return s167_list($items, $feed) + array('game' => $game, 'name' => S167_VIETLOTT[$game][0], 'plan' => $plan, 'next' => $next);
}

function s167_vl_quick(array $plan, array $last): int
{
    if (empty($plan['every_minutes']) || empty($plan['first'])) {
        return 0;
    }
    $step = (int) $plan['every_minutes'] * 60;
    $start = (new DateTimeImmutable(s167_day() . ' ' . $plan['first'], s167_zone()))->getTimestamp();
    $end = (new DateTimeImmutable(s167_day() . ' ' . $plan['last'], s167_zone()))->getTimestamp();
    if (time() >= $end) {
        return $start + DAY_IN_SECONDS;
    }
    return time() < $start ? $start : $start + (int) ceil((time() + 1 - $start) / $step) * $step;
}

function s167_vl_pots(array $row): array
{
    $sum = fn ($v) => (float) preg_replace('/\D/', '', (string) $v);
    if (isset($row['jackpot_1'])) {
        return $sum($row['jackpot_1']) > 0 ? array_values(array_filter(array($row['jackpot_1'], $row['jackpot_2'] ?? 0), fn ($v) => $sum($v) > 0)) : array();
    }
    return $sum($row['jackpot'] ?? 0) > 0 ? array($row['jackpot']) : array();
}

function s167_pot_note(array $draw): string
{
    $floor = array('power655' => array(30000000000, 3000000000), 'mega645' => array(12000000000))[$draw['game']] ?? array();
    $names = array();
    foreach ($draw['jackpots'] as $i => $v) {
        if (isset($floor[$i]) && (float) preg_replace('/\D/', '', (string) $v) < $floor[$i]) {
            $names[] = 'Jackpot' . (count($floor) > 1 ? ' ' . ($i + 1) : '');
        }
    }
    return $names ? '<p class="s167-helpline">' . implode(', ', $names) . ' có nhiều vé cùng trúng. Số tiền ghi ở đây là phần của mỗi vé.</p>' : '';
}

function s167_vl_row(string $game, array $row): array
{
    return array(
        'game' => $game, 'ky' => (string) ($row['ky'] ?? ''), 'day' => (string) ($row['d'] ?? ''), 'numbers' => array_map('strval', (array) ($row['numbers'] ?? array())), 'special' => (string) ($row['special'] ?? ''),
        'jackpots' => s167_vl_pots($row),
        'sets' => (array) ($row['pr'] ?? array()), 'stats' => (array) ($row['stats'] ?? array()), 'total' => $row['total'] ?? null, 'size' => (string) ($row['size'] ?? ''), 'prizes' => (array) ($row['prizes'] ?? array()),
        'url' => s167_url('vl-draw', array($game, (string) ($row['ky'] ?? ''))),
    );
}

function s167_vl_draw(string $game, string $ky): array
{
    $feed = S167_Feed::get("lottery/vietlott/$game/$ky.json");
    $row = (array) ($feed['data']['items'][0] ?? array());
    return s167_list($row ? array(s167_vl_row($game, $row)) : array(), $feed);
}

function s167_vl_stats(string $game, int $draws = 60): array
{
    $list = s167_vl($game, $draws);
    $top = S167_VIETLOTT[$game][2];
    $count = $gap = array();
    if ($top) {
        for ($i = 1; $i <= $top; $i++) {
            $key = $game === 'bingo18' ? (string) $i : sprintf('%02d', $i);
            $count[$key] = 0;
            $gap[$key] = null;
        }
        foreach ($list['items'] as $i => $draw) {
            foreach ($draw['numbers'] as $n) {
                if (isset($count[$n])) {
                    $count[$n]++;
                    $gap[$n] ??= $i;
                }
            }
        }
    } else {
        $count = array_fill_keys(array_map('strval', range(0, 9)), 0);
        $gap = array_fill_keys(array_map('strval', range(0, 9)), null);
        foreach ($list['items'] as $i => $draw) {
            foreach ($draw['sets'] as $numbers) {
                foreach (str_split(implode('', (array) $numbers)) as $n) {
                    $count[$n]++;
                    $gap[$n] ??= $i;
                }
            }
        }
    }
    $used = count($list['items']);
    $hot = $count;
    arsort($hot);
    $gap = array_map(fn ($g) => $g ?? $used, $gap);
    $cold = $gap;
    arsort($cold);
    return array('count' => $count, 'gap' => $gap, 'hot' => $hot, 'cold' => $cold, 'draws' => $used, 'from' => $list['items'][$used - 1]['day'] ?? '', 'to' => $list['items'][0]['day'] ?? '', 'state' => $list['state'], 'at' => $list['at'], 'items' => $count, 'list' => $list);
}

function s167_sets(array $sets): string
{
    $html = '';
    foreach (array('db' => 'Đặc biệt', 'g1' => 'Giải nhất', 'g2' => 'Giải nhì', 'g3' => 'Giải ba') as $key => $name) {
        if (!empty($sets[$key])) {
            $html .= '<tr class="s167-set-' . $key . '"><th scope="row">' . $name . '</th><td>' . implode('', array_map(fn ($n) => '<span>' . esc_html((string) $n) . '</span>', (array) $sets[$key])) . '</td></tr>';
        }
    }
    return '<table class="s167-sets"><tbody>' . $html . '</tbody></table>';
}
