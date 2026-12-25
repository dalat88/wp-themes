<?php
defined('ABSPATH') || exit;

function s210_screen_when(array $e): string
{
    $old = $e['state'] !== 'ns' && $e['ts'] < time() - 11 * DAY_IN_SECONDS;
    if ($e['state'] === 'live' || $e['state'] === 'off') {
        return $e['label'];
    }
    return $old ? s210_time('d/m/Y', $e['ts']) : s210_time(s210_time('Y-m-d', $e['ts']) === s210_day() ? 'H:i' : 'H:i, d/m', $e['ts']);
}

function s210_ui_event(array $e): string
{
    $won = $e['home']['win'] ? ' s210-cell-home' : ($e['away']['win'] ? ' s210-cell-away' : '');
    $played = $e['home']['score'] !== '';
    return s210_event_open($e, 's210-cell' . $won) . '<span class="s210-cell-top"><span class="s210-cell-name">' . esc_html($e['home']['name']) . '</span>' . ($played ? '<b>' . esc_html((string) $e['home']['score']) . '</b>' : '') . '</span><span class="s210-cell-when">' . esc_html(s210_screen_when($e)) . '</span><span class="s210-cell-end">' . ($played ? '<b>' . esc_html((string) $e['away']['score']) . '</b>' : '') . '<span class="s210-cell-name">' . esc_html($e['away']['name']) . '</span></span>' . s210_event_close($e);
}

function s210_ui_post(array $p): string
{
    return '<article class="s210-logline"><time datetime="' . esc_attr(s210_time('c', $p['ts'])) . '">' . esc_html(s210_time('d/m/Y', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . '</p></article>';
}

function s210_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s210-sheetpage-head">' . s210_crumbs() . '<h1 class="s210-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s210-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s210_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s210-grouping-head">' . s210_league_mark($l) . '<h3 class="s210-grouping-name">' . $name . '</h3><span class="s210-grouping-count">' . esc_html(($l['country'] !== '' ? $l['country'] . ', ' : '') . count($group['items']) . ' trận') . '</span></header>';
}

function s210_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $gd = (int) $r['gd'];
        $all = max(1, (int) $r['w'] + (int) $r['d'] + (int) $r['l']);
        $w = round((int) $r['w'] / $all * 100, 1);
        $d = round((int) $r['d'] / $all * 100, 1);
        $bar = '<svg class="s210-split" viewBox="0 0 100 10" preserveAspectRatio="none" aria-hidden="true"><rect class="s210-split-lose" width="100" height="10"/><rect class="s210-split-draw" width="' . ($w + $d) . '" height="10"/><rect class="s210-split-win" width="' . $w . '" height="10"/></svg>';
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s210-zone-' . $r['zone'][0] . '"' : '') . '><td class="s210-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s210_who($r['team']) . '</th><td class="s210-rank-points">' . (int) $r['pts'] . '</td><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s210-large s210-rank-split"><span>' . (int) $r['w'] . ' / ' . (int) $r['d'] . ' / ' . (int) $r['l'] . '</span>' . $bar . '</td><td class="s210-large">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td>' . ($wide ? '<td class="s210-large">' . s210_form_marks($r['form']) . '</td>' : '') . '</tr>';
    }
    return '<div class="s210-slider"><table class="s210-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col">Điểm</th><th scope="col">Trận</th>' . ($wide ? '<th scope="col" class="s210-large">Thắng / hòa / thua</th><th scope="col" class="s210-large">Bàn</th>' : '') . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th>' . ($wide ? '<th scope="col" class="s210-large">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s210_track_line(array $m): string
{
    $marks = '';
    $last = array('home' => -9, 'away' => -9);
    $level = array('home' => 0, 'away' => 0);
    foreach ($m['events'] as $x) {
        if (!in_array($x['kind'], array('goal', 'own', 'red', 'yellow'), true) || !isset($last[$x['side']])) {
            continue;
        }
        $minute = min(95, (int) $x['min']);
        $level[$x['side']] = $minute - $last[$x['side']] < 3 ? ($level[$x['side']] + 1) % 3 : 0;
        $last[$x['side']] = $minute;
        $at = 10 + $minute * 10.2;
        $y = $x['side'] === 'home' ? 34 - $level[$x['side']] * 13 : 66 + $level[$x['side']] * 13;
        $marks .= in_array($x['kind'], array('goal', 'own'), true) ? '<circle class="s210-thread-goal" cx="' . $at . '" cy="' . $y . '" r="10"/>' : '<rect class="s210-thread-' . $x['kind'] . '" x="' . ($at - 4) . '" y="' . ($y - 7) . '" width="9" height="13" rx="1"/>';
    }
    $ticks = '';
    for ($i = 0; $i <= 90; $i += 15) {
        $ticks .= '<path d="M' . (10 + $i * 10.2) . ' 42v16"/>';
    }
    return '<figure class="s210-thread"><svg viewBox="0 0 1000 100" aria-hidden="true"><path class="s210-thread-rail" d="M10 50h970"/>' . $ticks . $marks . '</svg><figcaption><span>Bóng lăn</span><span>Hết hiệp 1</span><span>Hết giờ</span></figcaption></figure>';
}

function s210_balance(array $m): string
{
    $html = '';
    foreach (array('Ball Possession', 'expected_goals', 'Total Shots', 'Shots on Goal', 'Corner Kicks', 'Fouls') as $key) {
        if (!isset($m['stats'][$key])) {
            continue;
        }
        $s = $m['stats'][$key];
        $sum = (float) $s['home'] + (float) $s['away'];
        $part = $sum > 0 ? round((float) $s['home'] / $sum * 100, 1) : 50;
        $html .= '<li><b>' . esc_html($s['home']) . '</b><span>' . esc_html($s['name']) . '</span><b>' . esc_html($s['away']) . '</b><svg viewBox="0 0 100 6" preserveAspectRatio="none" aria-hidden="true"><rect class="s210-balance-away" width="100" height="6"/><rect class="s210-balance-home" width="' . $part . '" height="6"/></svg></li>';
    }
    return $html === '' ? '' : '<ul class="s210-balance">' . $html . '</ul>';
}

function s210_screen(array $m, bool $on): string
{
    $e = $m['event'];
    $side = function (array $t, string $key) use ($m) {
        $goals = '';
        foreach ($m['events'] as $x) {
            $goals .= $x['side'] === $key && in_array($x['kind'], array('goal', 'own', 'red'), true) ? '<li' . ($x['kind'] === 'red' ? ' class="s210-scorer-red"' : '') . '><b>' . esc_html($x['min']) . '</b> ' . esc_html($x['player'] . ($x['kind'] === 'red' ? ', thẻ đỏ' : ($x['kind'] === 'own' ? ', phản lưới' : ''))) . '</li>' : '';
        }
        return '<div class="s210-projector-team">' . s210_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2>' . ($goals !== '' ? '<ul>' . $goals . '</ul>' : '') . '</div>';
    };
    $stats = s210_balance($m);
    return '<article class="s210-projector-main s210-is-' . esc_attr($e['state']) . '" data-screen="' . esc_attr((string) $e['id']) . '"' . ($on ? '' : ' hidden') . '><p class="s210-projector-info"><b>' . esc_html($e['state'] === 'ns' ? 'Sắp đá' : $e['label']) . '</b> ' . esc_html(implode(', ', array_filter(array($e['league']['name'], $e['round'], s210_time('H:i d/m', $e['ts']))))) . '</p>'
        . '<div class="s210-projector-row">' . $side($e['home'], 'home') . '<strong class="s210-projector-score">' . ($e['home']['score'] !== '' ? '<span' . ($e['home']['win'] ? ' class="s210-projector-won"' : '') . '>' . esc_html((string) $e['home']['score']) . '</span><span' . ($e['away']['win'] ? ' class="s210-projector-won"' : '') . '>' . esc_html((string) $e['away']['score']) . '</span>' : esc_html(s210_time('H:i', $e['ts']))) . '</strong>' . $side($e['away'], 'away') . '</div>'
        . ($m['events'] ? s210_track_line($m) : '') . ($stats !== '' ? $stats : '<p class="s210-pointer">Nguồn chưa gửi số liệu so sánh của trận này.</p>') . ($e['url'] !== '' ? '<a class="s210-button" href="' . esc_url($e['url']) . '">Mở hồ sơ trận đấu</a>' : '') . '</article>';
}

function s210_feed_tile(array $e, bool $on): string
{
    $line = fn (array $t) => '<span' . ($t['win'] ? ' class="s210-channel-won"' : '') . '><em>' . esc_html($t['name']) . '</em><b>' . esc_html((string) $t['score']) . '</b></span>';
    return '<button type="button" class="s210-channel-tile" data-watch="' . esc_attr((string) $e['id']) . '" aria-pressed="' . ($on ? 'true' : 'false') . '"><small>' . esc_html(s210_screen_when($e) . ($e['state'] === 'ft' ? ', đã xong' : '')) . '</small>' . $line($e['home']) . $line($e['away']) . '</button>';
}

function s210_feed_row(array $e): string
{
    return s210_event_open($e, 's210-channel-row') . '<time>' . esc_html(s210_screen_when($e)) . '</time><span>' . esc_html($e['home']['name']) . '<br>' . esc_html($e['away']['name']) . '</span>' . ($e['home']['score'] !== '' ? '<b>' . esc_html((string) $e['home']['score']) . '<br>' . esc_html((string) $e['away']['score']) . '</b>' : '') . s210_event_close($e);
}
