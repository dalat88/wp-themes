<?php
defined('ABSPATH') || exit;

function s130_ui_event(array $e): string
{
    $score = s130_event_score($e);
    $open = $score === '–';
    $gap = $open ? 0 : (int) $e['home']['score'] - (int) $e['away']['score'];
    $side = function (array $t, int $by) {
        $cells = '';
        for ($i = 0; $i < min(8, $by); $i++) {
            $cells .= '<rect x="' . ($i * 12) . '" width="9" height="9"/>';
        }
        return '<span class="s130-sumrow-team">' . s130_logo($t, 24) . '<span class="s130-sumrow-name">' . esc_html($t['name']) . '</span>' . ($cells !== '' ? '<svg width="' . (12 * min(8, $by) - 3) . '" height="9" aria-hidden="true">' . $cells . '</svg>' : '') . '</span>';
    };
    $note = $e['state'] === 'live' || $e['state'] === 'off' || $e['state'] === 'unk' ? $e['label'] : s130_time('d/m', $e['ts']);
    return s130_event_open($e, 's130-sumrow') . $side($e['home'], $gap) . '<span class="s130-sumrow-mid"><b>' . esc_html($open ? s130_time('H:i', $e['ts']) : $score) . '</b><small>' . esc_html($note) . '</small></span>' . $side($e['away'], -$gap) . s130_event_close($e);
}

function s130_ui_post(array $p): string
{
    return '<article class="s130-read"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s130_time('c', $p['ts'])) . '">' . esc_html(s130_time('d/m', $p['ts'])) . '</time><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '</p></a></article>';
}

function s130_signed(int $n): string
{
    return $n > 0 ? '+' . $n : ($n < 0 ? '−' . abs($n) : '0');
}

function s130_axis(array $rows): string
{
    usort($rows, fn ($a, $b) => array((int) $b['gd'], (int) $b['gf']) <=> array((int) $a['gd'], (int) $a['gf']));
    $top = max(1, ...array_map(fn ($r) => abs((int) $r['gd']), $rows));
    $html = '';
    foreach ($rows as $r) {
        $gd = (int) $r['gd'];
        $bar = '<span class="s130-axis-bar"><svg width="' . round(70 * abs($gd) / $top, 1) . '%" height="26" aria-hidden="true"><rect width="100%" height="100%"/></svg><b>' . s130_signed($gd) . '</b></span>';
        $name = '<span class="s130-axis-name">' . s130_who($r['team'], 26) . '<small>' . (int) $r['gf'] . ' trừ ' . (int) $r['ga'] . '</small></span>';
        $html .= '<li class="' . ($gd < 0 ? 's130-axis-under' : 's130-axis-over') . '">' . ($gd < 0 ? $bar : $name) . '<i>' . (int) $r['rk'] . '</i>' . ($gd < 0 ? $name : $bar) . '</li>';
    }
    return '<ol class="s130-axis">' . $html . '</ol>';
}

function s130_odd_ranks(array $rows): array
{
    $by = $rows;
    usort($by, fn ($a, $b) => array((int) $b['gd'], (int) $b['gf']) <=> array((int) $a['gd'], (int) $a['gf']));
    $all = array();
    foreach ($by as $i => $r) {
        $all[] = array($r, $i + 1, $i + 1 - (int) $r['rk']);
    }
    $pick = function (int $sign) use ($all): array {
        $set = array_filter($all, fn ($x) => $x[2] * $sign > 1);
        usort($set, fn ($a, $b) => abs($b[2]) <=> abs($a[2]));
        return array_slice($set, 0, 4);
    };
    return array($pick(1), $pick(-1));
}

function s130_last_done(int $max): array
{
    $done = array();
    foreach (S130_SITE['top_leagues'] as $id) {
        $done = array_merge($done, array_filter(s130_event_pick(s130_fb_league((int) $id)['items'], 'ft'), fn ($e) => $e['home']['score'] !== '' && $e['ts'] > time() - 10 * DAY_IN_SECONDS));
    }
    usort($done, fn ($a, $b) => array(s130_time('Y-m-d', $b['ts']), $b['hot']) <=> array(s130_time('Y-m-d', $a['ts']), $a['hot']));
    return array_slice($done, 0, $max);
}

function s130_top_next(int $max): array
{
    $top = array_flip(S130_SITE['top_leagues']);
    $items = array_values(array_filter(s130_fb_hot(1000)['items'], fn ($e) => $e['state'] === 'ns' && isset($top[$e['league']['id']])));
    usort($items, fn ($a, $b) => array(s130_time('Y-m-d', $a['ts']), -$a['hot']) <=> array(s130_time('Y-m-d', $b['ts']), -$b['hot']));
    return array_slice($items, 0, $max);
}

function s130_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    if (!$group['rows']) {
        return '';
    }
    $top = max(1, ...array_map(fn ($r) => abs((int) $r['gd']), $group['rows']));
    $rows = '';
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $gd = (int) $r['gd'];
        $size = round(48 * abs($gd) / $top, 1);
        $cell = fn ($v) => '<td class="s130-expanse">' . $v . '</td>';
        $bar = '<td class="s130-expanse s130-rank-axis"><svg viewBox="0 0 100 14" preserveAspectRatio="none" aria-hidden="true"><rect class="' . ($gd < 0 ? 's130-under' : 's130-over') . '" x="' . ($gd < 0 ? 50 - $size : 50) . '" width="' . $size . '" height="14"/><path d="M50 0v14"/></svg></td>';
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s130-zone-' . $r['zone'][0] . '"' : '') . '><td class="s130-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s130_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>' . ($wide ? $cell((int) $r['gf']) . $cell((int) $r['ga']) . $bar : '') . '<td>' . s130_signed($gd) . '</td><td class="s130-rank-points">' . (int) $r['pts'] . '</td></tr>';
    }
    return '<div class="s130-glide"><table class="s130-rank">' . (preg_match('/^Bảng /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><span class="s130-sr">Hạng</span></th><th scope="col">Đội</th><th scope="col">Trận</th>' . ($wide ? '<th scope="col" class="s130-expanse">Ghi</th><th scope="col" class="s130-expanse">Thủng</th><th scope="col" class="s130-expanse">Âm, dương</th>' : '') . '<th scope="col">Hiệu số</th><th scope="col">Điểm</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s130_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s130-sheetpage-head"><div class="s130-sheetpage-left">' . s130_crumbs() . '<h1 class="s130-sheetpage-title">' . esc_html($title) . '</h1></div><div class="s130-sheetpage-right">' . ($lead !== '' ? '<p class="s130-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}
