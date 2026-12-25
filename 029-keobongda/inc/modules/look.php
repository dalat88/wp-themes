<?php
defined('ABSPATH') || exit;

function s230_tag(array $e): string
{
    $html = '';
    foreach (array('1', 'X', '2') as $i => $sign) {
        $html .= '<span><i>' . $sign . '</i>' . s230_od_price($e['od']['mw'][$i], (string) ($e['open']['mw'][$i] ?? '')) . '</span>';
    }
    return '<span class="s230-pilltag">' . $html . '</span>';
}

function s230_line_words(array $e): array
{
    $out = array();
    if (!empty($e['od']['ah'])) {
        $n = (float) $e['od']['ah'][0];
        $out['Chấp'] = $n == 0 ? 'đồng banh, ' . $e['od']['ah'][1] . ' / ' . $e['od']['ah'][2] : ($n < 0 ? $e['home']['name'] : $e['away']['name']) . ' chấp ' . ltrim(s230_od_sign((string) abs($n)), '+') . ', ' . $e['od']['ah'][1] . ' / ' . $e['od']['ah'][2];
    }
    if (!empty($e['od']['ou'])) {
        $out['Tài xỉu'] = ltrim(s230_od_sign($e['od']['ou'][0]), '+') . ' bàn, ' . $e['od']['ou'][1] . ' / ' . $e['od']['ou'][2];
    }
    return $out;
}

function s230_cover(array $e): string
{
    $m = s230_fb_match((int) $e['league']['id'], (int) $e['id']);
    $facts = $m['event'] ? array_slice(s230_facts($m), 0, 4) : array();
    $lines = '';
    foreach (s230_line_words($e) as $name => $text) {
        $lines .= '<div><dt>' . $name . '</dt><dd>' . esc_html($text) . '</dd></div>';
    }
    $scores = '';
    foreach (count($e['cs']) > 7 ? s230_od_scores($e['cs'], 3) : array() as $score => $p) {
        $scores .= '<li><b>' . esc_html((string) $score) . '</b> ' . round($p) . '%</li>';
    }
    return s230_event_open($e, 's230-poster-main') . '<span class="s230-poster-kicker">' . esc_html($e['league']['name'] . ', ' . s230_time('H:i', $e['ts']) . ' ' . s230_small_first(s230_day_label(s230_time('Y-m-d', $e['ts'])))) . '</span><strong class="s230-poster-title">' . esc_html($e['home']['name']) . ' <small>tiếp</small> ' . esc_html($e['away']['name']) . '</strong><span class="s230-poster-photo">' . s230_logo($e['home'], 120) . s230_logo($e['away'], 120) . '</span>' . s230_tag($e) . s230_event_close($e)
        . '<div class="s230-poster-foot">' . ($lines !== '' ? '<dl>' . $lines . '</dl>' : '') . ($scores !== '' ? '<div><h3>Tỷ số được chờ</h3><ul>' . $scores . '</ul></div>' : '') . '</div>' . ($facts ? '<div class="s230-poster-text"><p>' . implode('</p><p>', array_map('esc_html', $facts)) . '</p></div>' : '');
}

function s230_paper(array $e): string
{
    return s230_event_open($e, 's230-paper') . '<span class="s230-paper-top"><span>' . esc_html($e['league']['name']) . '</span><time datetime="' . esc_attr(s230_time('c', $e['ts'])) . '">' . esc_html(s230_time('H:i d/m', $e['ts'])) . '</time></span><strong>' . s230_logo($e['home'], 26) . '<span>' . esc_html($e['home']['name']) . '</span></strong><strong>' . s230_logo($e['away'], 26) . '<span>' . esc_html($e['away']['name']) . '</span></strong>' . s230_tag($e) . s230_event_close($e);
}

function s230_advert(array $e): string
{
    $ou = $e['od']['ou'] ?? array();
    return s230_event_open($e, 's230-advert') . '<time datetime="' . esc_attr(s230_time('c', $e['ts'])) . '">' . esc_html(s230_time('H:i', $e['ts'])) . '<small>' . esc_html(s230_time('d/m', $e['ts'])) . '</small></time><span class="s230-advert-pair">' . esc_html($e['home']['name']) . '<br>' . esc_html($e['away']['name']) . ($ou ? '<small>Tài xỉu ' . esc_html(ltrim(s230_od_sign($ou[0]), '+') . ': ' . $ou[1] . ' / ' . $ou[2]) . '</small>' : '') . '</span>' . s230_tag($e) . s230_event_close($e);
}

function s230_column(array $e, array $facts): string
{
    if (!$facts) {
        return '';
    }
    $name = esc_html($e['home']['name'] . ' và ' . $e['away']['name']);
    return '<article class="s230-column"><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $name . '</a>' : $name) . '</h3><p>' . implode('</p><p>', array_map('esc_html', $facts)) . '</p></article>';
}

function s230_home_live(array $live): string
{
    $html = '';
    foreach (array_slice(array_values(array_filter($live['items'], fn ($e) => !empty($e['od']['mw']))), 0, 5) as $e) {
        $html .= '<li>' . s230_event_open($e, 's230-extra' . ($e['shut'] ? ' s230-pricebox-shut' : '')) . '<b class="s230-extra-min">' . esc_html($e['label']) . '</b><span class="s230-extra-pair">' . esc_html($e['home']['name']) . ' <b>' . esc_html($e['home']['score'] . '-' . $e['away']['score']) . '</b> ' . esc_html($e['away']['name']) . '</span>' . s230_tag($e) . s230_event_close($e) . '</li>';
    }
    return s230_live('extra', $html === '' ? '<p class="s230-extra-none"><b>Bản in nóng</b> Chưa trận nào đang đá có giá. Khi có, tỷ số và giá mới in ở dòng này.</p>' : '<section class="s230-extras"><h2>Bản in nóng</h2><ul>' . $html . '</ul></section>');
}

function s230_od_cell(string $market, array $e): string
{
    [$title, $names, $line] = S230_MARKETS[$market];
    $now = $e['od'][$market] ?? array();
    if (!$now) {
        return '<div class="s230-pricebox-cell s230-pricebox-blank" data-market="' . esc_attr($market) . '"><span class="s230-pricebox-label">' . esc_html($title) . '</span><span class="s230-nil">chưa in</span></div>';
    }
    $was = $e['open'][$market] ?? array();
    $same = !$line || ($was[0] ?? null) === $now[0];
    $html = '';
    foreach ($names as $i => $name) {
        $at = $line ? $i + 1 : $i;
        $html .= '<span class="s230-pricebox-side"><i>' . esc_html($name) . '</i>' . s230_od_price((string) $now[$at], $same ? (string) ($was[$at] ?? '') : '') . '</span>';
    }
    $mark = $line ? '<b>' . esc_html(str_ends_with($market, 'ah') ? s230_od_sign((string) $now[0]) : ltrim(s230_od_sign((string) $now[0]), '+')) . '</b>' : '';
    return '<div class="s230-pricebox-cell" data-market="' . esc_attr($market) . '"><span class="s230-pricebox-label">' . esc_html($title) . $mark . '</span><span class="s230-pricebox-strip">' . $html . '</span></div>';
}

function s230_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s230-notice-team' . ($t['win'] ? ' s230-notice-won' : '') . '">' . s230_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span><i aria-hidden="true"></i>' . ($t['score'] !== '' ? '<b>' . esc_html((string) $t['score']) . '</b>' : '') . '</span>';
    return s230_event_open($e, 's230-notice') . '<span class="s230-notice-when"><b>' . esc_html($e['state'] === 'ns' ? s230_time('H:i', $e['ts']) : $e['label']) . '</b> ' . esc_html(s230_time('d/m', $e['ts'])) . '</span>' . $side($e['home']) . $side($e['away']) . s230_event_close($e);
}

function s230_ui_post(array $p): string
{
    return '<article class="s230-clipping"><a href="' . esc_url($p['url']) . '"><p>' . esc_html($p['cat']) . '</p><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s230_time('c', $p['ts'])) . '">' . esc_html(s230_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s230_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s230-document-head">' . s230_crumbs() . '<h1 class="s230-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s230-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s230_match_head(array $m): string
{
    $e = $m['event'];
    $odds = s230_live_odds($e);
    $name = fn (array $t) => $t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name']);
    $meta = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', !empty($odds['early']) && !empty($odds['od']['mw']) ? 'Giá trước trận' : ''));
    return '<div class="s230-goals s230-is-' . $e['state'] . '"><p class="s230-goals-meta">' . esc_html(implode(', ', $meta)) . '</p><div class="s230-goals-print">' . s230_logo($e['home'], 72) . '<p class="s230-goals-team">' . $name($e['home']) . '</p><p class="s230-goals-big">' . esc_html($e['home']['score'] !== '' ? $e['home']['score'] . '-' . $e['away']['score'] : s230_time('H:i', $e['ts'])) . '<small>' . esc_html($e['state'] === 'ns' ? s230_day_label(s230_time('Y-m-d', $e['ts'])) : $e['label']) . '</small></p><p class="s230-goals-team">' . $name($e['away']) . '</p>' . s230_logo($e['away'], 72) . '</div>' . (empty($odds['od']['mw']) ? '' : s230_tag($odds)) . '</div>';
}
