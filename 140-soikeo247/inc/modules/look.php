<?php
defined('ABSPATH') || exit;

function s221_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s221-thread-team' . ($t['win'] ? ' s221-thread-won' : '') . '">' . s221_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s221_event_open($e, 's221-thread')
        . '<span class="s221-thread-when"><b>' . esc_html($e['state'] === 'ns' ? s221_time('H:i', $e['ts']) : $e['label']) . '</b><small>' . esc_html(s221_time('d/m', $e['ts'])) . '</small></span>'
        . $side($e['home']) . '<b class="s221-thread-score">' . esc_html(s221_event_score($e, '–')) . '</b>' . $side($e['away'])
        . s221_event_close($e);
}

function s221_ui_post(array $p): string
{
    return '<article class="s221-slip"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s221_time('c', $p['ts'])) . '">' . esc_html(s221_time('d/m/Y', $p['ts'])) . '</time><h3>' . esc_html($p['title']) . '</h3><span>' . esc_html($p['cat']) . '</span></a></article>';
}

function s221_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s221-canvas-head">' . s221_crumbs() . '<h1 class="s221-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s221-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s221_ledger(array $e, array $markets): string
{
    $rows = '';
    foreach ($markets as $market) {
        $now = $e['od'][$market] ?? array();
        if (!$now) {
            continue;
        }
        [$title, , $line] = S221_MARKETS[$market];
        $was = $e['open'][$market] ?? array();
        $same = $was && (!$line || $was[0] === $now[0]);
        foreach (s221_od_sides($market, $now) as $i => [$name, $price]) {
            $first = (string) ($was[$line ? $i + 1 : $i] ?? '');
            $old = $first === '' ? '–' : ($same ? s221_od_price($first) : '<small>mốc ' . esc_html(s221_od_sign((string) $was[0], $market === 'ah' && $i === 1)) . '</small>');
            $who = $line && $market === 'ah' ? array('Chủ ', 'Khách ')[$i] . $name : ($market === 'mw' ? array('Chủ', 'Hoà', 'Khách')[$i] : $name);
            $rows .= '<tr' . ($i ? '' : ' class="s221-ledger-first"') . '><th scope="row">' . ($i ? '<span class="s221-sr">' . esc_html($title) . '</span>' : esc_html($title)) . '</th><td>' . esc_html($who) . '</td><td class="s221-ledger-old">' . $old . '</td><td class="s221-ledger-now">' . s221_od_price($price, $same ? $first : '') . '</td></tr>';
        }
    }
    return $rows === '' ? '<p>Nguồn chưa mở giá cho trận này.</p>' : '<table class="s221-ledger"><thead><tr><th scope="col">Kèo</th><th scope="col">Cửa</th><th scope="col">Mở cửa</th><th scope="col">Hiện tại</th></tr></thead><tbody>' . $rows . '</tbody></table>';
}

function s221_odds_bar(array $e): string
{
    if (!$e['chance']) {
        return '';
    }
    [$a, $x, $b] = array_map(fn ($p) => (int) round($p), $e['chance']);
    return '<figure class="s221-track"><svg viewBox="0 0 100 8" preserveAspectRatio="none" aria-hidden="true"><rect class="s221-track-home" width="' . $a . '" height="8"/><rect class="s221-track-draw" x="' . $a . '" width="' . $x . '" height="8"/><rect class="s221-track-away" x="' . ($a + $x) . '" width="' . (100 - $a - $x) . '" height="8"/></svg><figcaption><span>Chủ ' . $a . '%</span><span>Hoà ' . $x . '%</span><span>Khách ' . $b . '%</span></figcaption></figure>';
}

function s221_likely(array $e): string
{
    $set = count($e['cs']) > 7 ? s221_od_scores($e['cs'], 3) : array();
    $html = '';
    foreach ($set as $score => $p) {
        $html .= '<b>' . esc_html((string) $score) . '</b> ' . s221_number($p, 1) . '% ';
    }
    return $html === '' ? '' : '<p class="s221-likely">Tỷ số hay gặp: ' . $html . '</p>';
}

function s221_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    if (!$m['event']) {
        return '';
    }
    $e = s221_od_join($m['event']);
    $facts = s221_facts_list($m);
    $team = fn (array $t) => '<span class="s221-pair-team">' . s221_logo($t, 30) . '<span>' . esc_html($t['name']) . '</span></span>';
    $name = $team($e['home']) . '<i>gặp</i>' . $team($e['away']);
    return '<article class="s221-spread"' . s221_event_attrs($e) . '><div class="s221-leaf s221-leaf-why"><p class="s221-leaf-when"><time datetime="' . esc_attr(s221_time('c', $e['ts'])) . '">' . esc_html(s221_time('H:i', $e['ts']) . ' ' . s221_small_first(s221_day_label(s221_time('Y-m-d', $e['ts'])))) . '</time><span>' . esc_html($e['league']['name']) . '</span></p><h2 class="s221-pair">' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $name . '</a>' : $name) . '</h2>'
        . ($facts !== '' ? $facts : '<p>Nguồn chưa có phong độ và đối đầu của cặp này.</p>')
        . '</div><div class="s221-leaf s221-leaf-sum">' . s221_ledger($e, $markets) . s221_odds_bar($e) . s221_likely($e) . ($e['url'] !== '' ? '<a class="s221-section-link" href="' . esc_url($e['url']) . '">Lật trang chi tiết' . s221_icon('go', 16) . '</a>' : '') . '</div></article>';
}

function s221_after_note(array $s): string
{
    $e = $s['event'];
    $title = $e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($s['title']) . '</a>' : esc_html($s['title']);
    return '<article class="s221-memo"><span class="s221-memo-kind">' . esc_html($s['kind']) . '</span><h3>' . $title . '</h3><p>' . esc_html($s['text']) . '</p></article>';
}

function s221_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t, string $role) => '<div class="s221-leaf s221-goals-team">' . s221_logo($t, 64) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2><p>' . $role . '</p></div>';
    $meta = array_filter(array($e['round'], s221_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s221-booker s221-goals s221-is-' . $e['state'] . '"><div class="s221-spread">' . $side($e['home'], 'Chủ nhà') . $side($e['away'], 'Đội khách') . '<div class="s221-goals-mid"><strong>' . esc_html($e['state'] === 'ns' ? s221_time('H:i', $e['ts']) : s221_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s221_day_label(s221_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div></div><p class="s221-goals-meta">' . esc_html(implode(' · ', $meta)) . '</p></div>';
}

function s221_home_live(array $live): string
{
    $rows = implode('', array_map(fn ($e) => s221_od_row($e, array('ah', 'ou', 'mw')), array_slice($live['items'], 0, 6)));
    return $rows === '' ? '' : '<div class="s221-sheet">' . s221_live('home-live', s221_section('Ghi giữa trận', '<div class="s221-pricebox-list">' . $rows . '</div>', s221_url('odds-live'), 'Mọi trận đang đá')) . '</div>';
}
