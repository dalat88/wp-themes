<?php
defined('ABSPATH') || exit;

const S158_REGIONS = array('mb' => array('Miền Bắc', 'XSMB', '18:15'), 'mt' => array('Miền Trung', 'XSMT', '17:15'), 'mn' => array('Miền Nam', 'XSMN', '16:15'));
const S158_PRIZES = array('db' => 'Đặc biệt', 'g1' => 'Giải nhất', 'g2' => 'Giải nhì', 'g3' => 'Giải ba', 'g4' => 'Giải tư', 'g5' => 'Giải năm', 'g6' => 'Giải sáu', 'g7' => 'Giải bảy', 'g8' => 'Giải tám');
const S158_SIZES = array(
    'mb' => array('db' => array(1, 5), 'g1' => array(1, 5), 'g2' => array(2, 5), 'g3' => array(6, 5), 'g4' => array(4, 4), 'g5' => array(6, 4), 'g6' => array(3, 3), 'g7' => array(4, 2)),
    'mn' => array('db' => array(1, 6), 'g1' => array(1, 5), 'g2' => array(1, 5), 'g3' => array(2, 5), 'g4' => array(7, 5), 'g5' => array(1, 4), 'g6' => array(3, 4), 'g7' => array(1, 3), 'g8' => array(1, 2)),
);
const S158_PLACES = array('an-giang' => 'An Giang', 'bac-lieu' => 'Bạc Liêu', 'bac-ninh' => 'Bắc Ninh', 'ben-tre' => 'Bến Tre', 'binh-dinh' => 'Bình Định', 'binh-duong' => 'Bình Dương', 'binh-phuoc' => 'Bình Phước', 'binh-thuan' => 'Bình Thuận', 'ca-mau' => 'Cà Mau', 'can-tho' => 'Cần Thơ', 'da-lat' => 'Đà Lạt', 'lam-dong' => 'Đà Lạt', 'da-nang' => 'Đà Nẵng', 'dak-lak' => 'Đắk Lắk', 'dak-nong' => 'Đắk Nông', 'dong-nai' => 'Đồng Nai', 'dong-thap' => 'Đồng Tháp', 'gia-lai' => 'Gia Lai', 'ha-noi' => 'Hà Nội', 'hai-phong' => 'Hải Phòng', 'hau-giang' => 'Hậu Giang', 'khanh-hoa' => 'Khánh Hoà', 'kien-giang' => 'Kiên Giang', 'kon-tum' => 'Kon Tum', 'long-an' => 'Long An', 'nam-dinh' => 'Nam Định', 'ninh-thuan' => 'Ninh Thuận', 'phu-yen' => 'Phú Yên', 'quang-binh' => 'Quảng Bình', 'quang-nam' => 'Quảng Nam', 'quang-ngai' => 'Quảng Ngãi', 'quang-ninh' => 'Quảng Ninh', 'quang-tri' => 'Quảng Trị', 'soc-trang' => 'Sóc Trăng', 'tay-ninh' => 'Tây Ninh', 'thai-binh' => 'Thái Bình', 'thua-thien-hue' => 'Thừa Thiên Huế', 'tien-giang' => 'Tiền Giang', 'tp-hcm' => 'TP.HCM', 'tra-vinh' => 'Trà Vinh', 'vinh-long' => 'Vĩnh Long', 'vung-tau' => 'Vũng Tàu');

function s158_place(string $id): string
{
    return S158_PLACES[$id] ?? ucwords(str_replace('-', ' ', $id));
}

function s158_lot_draw(string $region, array $row): array
{
    $draw = array('region' => $region, 'day' => (string) ($row['d'] ?? ''), 'state' => (string) ($row['state'] ?? 'complete'), 'boards' => array());
    if ($region === 'mb') {
        $draw['boards'][] = array('id' => (string) ($row['draw_i'] ?? ''), 'name' => s158_place((string) ($row['draw_i'] ?? '')), 'prizes' => (array) ($row['pr'] ?? array()));
        return $draw;
    }
    foreach ((array) ($row['ps'] ?? array()) as $p) {
        $draw['boards'][] = array('id' => (string) $p['i'], 'name' => s158_place((string) $p['i']), 'prizes' => (array) ($p['g'] ?? array()));
    }
    return $draw;
}

function s158_lot_live(string $region): ?array
{
    $feed = S158_Feed::get('lottery/live.json');
    $row = (array) ($feed['data'][$region] ?? array());
    return $row ? s158_lot_draw($region, $row) : null;
}

function s158_lot_history(string $region, int $max = 30): array
{
    $feed = S158_Feed::get("lottery/region/$region.json");
    $rows = array_values((array) ($feed['data']['items'] ?? array()));
    $balls = fn (int $i) => $rows[$i]['pr'] ?? array_column((array) ($rows[$i]['ps'] ?? array()), 'g');
    $rows = array_filter($rows, fn ($i) => !isset($rows[$i + 1]) || $balls($i) !== $balls($i + 1), ARRAY_FILTER_USE_KEY);
    $items = array_map(fn ($row) => s158_lot_draw($region, (array) $row), array_slice($rows, 0, $max));
    $live = s158_lot_live($region);
    if ($live && $live['boards'] && $live['day'] !== '' && (!$items || $live['day'] >= $items[0]['day'])) {
        $items = array_slice(array_merge(array($live), array_values(array_filter($items, fn ($d) => $d['day'] !== $live['day']))), 0, $max);
    }
    return s158_list($items, $feed);
}

function s158_lot_day(string $region, string $day): array
{
    $list = s158_lot_history($region, 365);
    return s158_list(array_values(array_filter($list['items'], fn ($d) => $d['day'] === $day)), $list);
}

function s158_lot_province(string $id, int $max = 30): array
{
    $feed = S158_Feed::get("lottery/province/$id.json");
    $items = array();
    foreach (array_slice((array) ($feed['data']['items'] ?? array()), 0, $max) as $row) {
        $items[] = array('region' => (string) $row['r'], 'day' => (string) $row['d'], 'state' => 'complete', 'boards' => array(array('id' => $id, 'name' => s158_place($id), 'prizes' => (array) ($row['g'] ?? $row['pr'] ?? array()))));
    }
    return s158_list($items, $feed);
}

function s158_lot_tails(array $board): array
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

function s158_lot_heads(array $board): array
{
    $heads = array_fill(0, 10, array());
    $ends = array_fill(0, 10, array());
    foreach (s158_lot_tails($board) as [$n, $top]) {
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

function s158_lot_stats(string $region, int $draws = 30, string $place = ''): array
{
    $list = $place !== '' ? s158_lot_province($place, $draws) : s158_lot_history($region, $draws);
    $count = $gap = array();
    for ($i = 0; $i < 100; $i++) {
        $count[sprintf('%02d', $i)] = 0;
        $gap[sprintf('%02d', $i)] = null;
    }
    $tops = array();
    foreach ($list['items'] as $i => $draw) {
        foreach ($draw['boards'] as $board) {
            foreach (s158_lot_tails($board) as [$n, $top]) {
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

function s158_lot_calendar(): array
{
    $week = array();
    foreach (array('mb', 'mt', 'mn') as $region) {
        foreach (s158_lot_history($region, 14)['items'] as $draw) {
            $n = (int) s158_time('N', s158_day_ts($draw['day']));
            foreach ($draw['boards'] as $board) {
                $week[$n][$region][$board['id']] = $board['name'];
            }
        }
    }
    ksort($week);
    return $week;
}

function s158_lot_place_url(string $id): string
{
    if (in_array($id, array('ha-noi', 'quang-ninh', 'bac-ninh', 'hai-phong', 'nam-dinh', 'thai-binh'), true)) {
        return s158_url('lot-region', array('mb'));
    }
    return s158_url('lot-province', array($id));
}

function s158_lot_place_link(string $id, string $html): string
{
    $url = s158_lot_place_url($id);
    return $url !== '' ? '<a href="' . esc_url($url) . '">' . $html . '</a>' : $html;
}

function s158_lot_places(): array
{
    $out = array();
    foreach (s158_lot_calendar() as $n => $regions) {
        foreach ($regions as $region => $places) {
            foreach ($places as $id => $name) {
                $out[$region][$id] ??= array('name' => $name, 'days' => array());
                $out[$region][$id]['days'][] = $n;
            }
        }
    }
    return $out;
}

function s158_next_draw(array $times, array $weekdays = array()): int
{
    for ($i = 0; $i < 8; $i++) {
        $day = s158_day($i);
        if ($weekdays && !in_array((int) s158_time('N', s158_day_ts($day)), $weekdays, true)) {
            continue;
        }
        foreach ($times as $time) {
            $ts = (new DateTimeImmutable($day . ' ' . $time, s158_zone()))->getTimestamp();
            if ($ts > time()) {
                return $ts;
            }
        }
    }
    return 0;
}

function s158_region_next(string $region): int
{
    return s158_next_draw(array(S158_REGIONS[$region][2]));
}

function s158_countdown(int $ts, string $label): string
{
    $left = max(0, $ts - time());
    $html = '';
    foreach (array('giờ' => intdiv($left, 3600), 'phút' => intdiv($left % 3600, 60), 'giây' => $left % 60) as $unit => $n) {
        $html .= '<span class="s158-amount-cell"><b data-unit>' . sprintf('%02d', $n) . '</b><small>' . $unit . '</small></span>';
    }
    return $ts ? '<div class="s158-amount" data-until="' . $ts . '"><span class="s158-amount-label">' . esc_html($label) . ' <time datetime="' . esc_attr(s158_time('c', $ts)) . '">' . esc_html(s158_time('H:i', $ts) . ' ' . mb_strtolower(s158_day_label(s158_time('Y-m-d', $ts)))) . '</time></span><span class="s158-amount-cells" aria-hidden="true">' . $html . '</span></div>' : '';
}
