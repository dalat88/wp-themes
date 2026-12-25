<?php
defined('ABSPATH') || exit;

function s290_rack_units(): array
{
    $ids = array_map('intval', S290_SITE['top_leagues']);
    S290_Feed::many(array_merge(array_map(fn ($id) => "football/standings/$id.json", $ids), array(s290_fb_path('fixtures', s290_day(-1)))));
    $out = array();
    foreach ($ids as $id) {
        $table = s290_fb_table($id);
        $rows = $table['items'] ? array_merge(...array_column($table['items'], 'rows')) : array();
        if (!$rows) {
            continue;
        }
        $played = intdiv((int) array_sum(array_column($rows, 'pl')), 2);
        $total = in_array($id, array(2, 3), true) ? count($rows) * 4 : count($rows) * (count($rows) - 1);
        $out[] = array(
            'id' => $id, 'name' => $table['league']['name'], 'url' => s290_url('standings', array($id, $table['league']['name'])), 'at' => (int) $table['at'],
            'played' => $played, 'total' => max($played, $total), 'rate' => s290_number(array_sum(array_column($rows, 'gf')) / max(1, $played), 2),
            'lamp' => $table['state'] === 'ok' ? array('ok', 'Vừa đọc được') : array('old', 'Đang dùng bản lưu cũ'),
        );
    }
    return $out;
}

function s290_rack_commands(array $rack): array
{
    $out = array();
    foreach (array('results' => 'Kết quả hôm nay', 'fixtures' => 'Lịch đấu hôm nay', 'best' => 'Điểm cầu thủ', 'odds' => 'Tỷ lệ trước trận', 'league' => 'Mọi giải đấu') as $view => $name) {
        $out[] = array($name, s290_url($view));
    }
    foreach ($rack as $u) {
        foreach (array('standings' => 'Bảng điểm', 'stats' => 'Thống kê', 'form' => 'Phong độ') as $view => $name) {
            $out[] = array($name . ' ' . $u['name'], s290_url($view, array($u['id'], $u['name'])));
        }
    }
    return array_map(fn ($c) => array($c[0], $c[1], remove_accents(mb_strtolower($c[0]))), array_values(array_filter($out, fn ($c) => $c[1] !== '')));
}

function s290_rack_bays(int $n, int $total): string
{
    $on = (int) round(20 * $n / max(1, $total));
    $d = array('', '');
    for ($i = 0; $i < 20; $i++) {
        $d[$i < $on ? 0 : 1] .= 'M' . (10 * $i + 1) . ' 1h8v20h-8z';
    }
    return '<svg viewBox="0 0 200 22" preserveAspectRatio="none" aria-hidden="true">' . ($d[0] !== '' ? '<path class="s290-bay-on" d="' . $d[0] . '"/>' : '') . ($d[1] !== '' ? '<path class="s290-bay-off" d="' . $d[1] . '"/>' : '') . '</svg>';
}

function s290_rack_hours(array $items): string
{
    $hours = array_fill(0, 24, array('ft' => 0, 'live' => 0, 'ns' => 0, 'off' => 0));
    foreach ($items as $e) {
        $kind = isset($hours[0][$e['state']]) ? $e['state'] : 'off';
        $hours[(int) s290_time('G', $e['ts'])][$kind]++;
    }
    $max = max(1, ...array_map('array_sum', $hours));
    $svg = '';
    foreach ($hours as $h => $set) {
        $x = 40 + $h * 45;
        $y = 250;
        $sum = array_sum($set);
        $svg .= '<g><title>' . $h . ' giờ: ' . $sum . ' trận</title>';
        foreach ($set as $kind => $n) {
            if ($n) {
                $tall = round(200 * $n / $max, 1);
                $y = round($y - $tall, 1);
                $svg .= '<rect class="s290-on-' . $kind . '" x="' . $x . '" y="' . $y . '" width="37" height="' . max(1, $tall - 2) . '"/>';
            }
        }
        $svg .= ($sum ? '<text class="s290-hours-n" x="' . ($x + 18.5) . '" y="' . ($y - 8) . '">' . $sum . '</text>' : '') . '<text x="' . ($x + 18.5) . '" y="272">' . $h . 'h</text></g>';
    }
    return '<svg class="s290-hours" viewBox="0 0 1130 284" role="img" aria-label="Số trận theo từng giờ trong ngày"><line x1="40" x2="1120" y1="250" y2="250"/><text x="0" y="22" class="s290-hours-unit">trận</text>' . $svg . '</svg>';
}

function s290_rack_matrix(array $done): string
{
    $cells = array_fill(0, 6, array_fill(0, 6, 0));
    foreach ($done as $e) {
        $cells[min(5, (int) $e['home']['score'])][min(5, (int) $e['away']['score'])]++;
    }
    $max = max(1, ...array_map('max', $cells));
    $name = fn (int $i) => $i === 5 ? '5+' : (string) $i;
    $html = '';
    foreach ($cells as $i => $row) {
        $html .= '<tr><th scope="row">' . $name($i) . '</th>';
        foreach ($row as $j => $n) {
            $html .= '<td class="s290-heat-' . ($n ? (int) ceil(5 * $n / $max) : 0) . '" title="' . esc_attr('Tỷ số ' . $name($i) . '-' . $name($j) . ': ' . $n . ' trận') . '">' . ($n ?: '') . '</td>';
        }
        $html .= '</tr>';
    }
    return '<table><thead><tr><th scope="col"><span>nhà \ khách</span></th>' . implode('', array_map(fn ($i) => '<th scope="col">' . $name($i) . '</th>', range(0, 5))) . '</tr></thead><tbody>' . $html . '</tbody></table>';
}

function s290_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    if (!$group['rows']) {
        return '';
    }
    $rows = $max ? array_slice($group['rows'], 0, $max) : $group['rows'];
    $top = max(1, ...array_map('intval', array_column($rows, 'pts')));
    $html = '';
    foreach ($rows as $r) {
        $gd = (int) $r['gd'];
        $html .= '<tr' . ($r['zone'][0] !== '' ? ' class="s290-zone-' . $r['zone'][0] . '"' : '') . '><td class="s290-rank-no">' . str_pad((string) (int) $r['rk'], 2, '0', STR_PAD_LEFT) . '</td><th scope="row">' . s290_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>' . ($wide ? '<td class="s290-expanse">' . (int) $r['w'] . '/' . (int) $r['d'] . '/' . (int) $r['l'] . '</td><td class="s290-expanse">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '') . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s290-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? '<td class="s290-expanse s290-rank-bar"><svg viewBox="0 0 100 8" preserveAspectRatio="none" aria-hidden="true"><rect width="' . round(100 * max(0, (int) $r['pts']) / $top, 1) . '" height="8"/></svg></td>' : '') . '</tr>';
    }
    return '<div class="s290-roll"><table class="s290-rank">' . (preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col">Trận</th>' . ($wide ? '<th scope="col" class="s290-expanse">T/H/B</th><th scope="col" class="s290-expanse">Bàn</th>' : '') . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s290-expanse">So với đội đầu bảng</th>' : '') . '</tr></thead><tbody>' . $html . '</tbody></table></div>';
}

function s290_ui_event(array $e): string
{
    $show = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $team = fn (array $t, string $k) => '<span class="s290-wire-' . $k . ($t['win'] ? ' s290-wire-won' : '') . '">' . esc_html($t['name']) . '</span>';
    return s290_event_open($e, 's290-wire') . '<span class="s290-wire-at">' . esc_html(s290_time($e['ts'] < time() - 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts'])) . ' <b>' . s290_time('H:i', $e['ts']) . '</b></span>' . $team($e['home'], 'home') . '<b class="s290-wire-score">' . ($show ? esc_html($e['home']['score'] . ':' . $e['away']['score']) : '-:-') . '</b>' . $team($e['away'], 'away') . '<span class="s290-wire-say">' . esc_html($e['state'] === 'ns' ? 'chờ' : ($e['state'] === 'ft' ? 'xong' : $e['label'])) . '</span>' . s290_event_close($e);
}

function s290_ui_post(array $p): string
{
    return '<article class="s290-file"><time datetime="' . esc_attr(s290_time('c', $p['ts'])) . '">' . esc_html(s290_time('d/m/Y H:i', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3>' . ($p['lead'] !== '' ? '<p>' . esc_html($p['lead']) . '</p>' : '') . '</article>';
}

function s290_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s290-leaf-head"><div class="s290-window"><div class="s290-window-bar">' . s290_crumbs() . '</div><h1 class="s290-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s290-leaf-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s290_group_head(array $group): string
{
    $l = $group['league'];
    $name = esc_html($l['name']);
    return '<header class="s290-family-head"><h3 class="s290-family-name">' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . $name . '</a>' : $name) . (!empty($l['country']) ? ' <small>' . esc_html($l['country']) . '</small>' : '') . '</h3><span class="s290-family-count">' . count($group['items']) . ' trận</span></header>';
}

function s290_match_head(array $m): string
{
    $e = $m['event'];
    $team = fn (array $t) => s290_logo($t, 56) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2><strong>' . esc_html($e['home']['score'] === '' ? '-' : (string) $t['score']) . '</strong>';
    $facts = array_filter(array('trạng thái' => $e['state'] === 'ns' ? 'chưa đá' : $e['label'], 'giờ bóng lăn' => s290_time('H:i d/m/Y', $e['ts']), 'giải' => $e['league']['name'], 'vòng' => $e['round'], 'sân' => $e['venue'], 'trọng tài' => $m['referee'], 'ghi chú' => $e['note']));
    return '<div class="s290-record s290-is-' . $e['state'] . '"><div class="s290-record-score"><div>' . $team($e['home']) . '</div><div>' . $team($e['away']) . '</div></div><dl>' . implode('', array_map(fn ($k, $v) => '<div><dt>' . esc_html($k) . '</dt><dd>' . esc_html($v) . '</dd></div>', array_keys($facts), $facts)) . '</dl></div>';
}
