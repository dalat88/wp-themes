<?php
defined('ABSPATH') || exit;

function s242_line_up(): array
{
    S242_Feed::many(array(s242_fb_path('fixtures', s242_day()), s242_fb_path('fixtures', s242_day(1))));
    $now = s242_fb_day(s242_day());
    $end = s242_day_ts(s242_day(1)) + 7 * HOUR_IN_SECONDS;
    $items = array_values(array_filter(array_merge($now['items'], s242_fb_day(s242_day(1))['items']), fn ($e) => $e['state'] === 'ns' && $e['ts'] > time() - 600 && $e['ts'] < $end));
    $top = array_flip(S242_SITE['top_leagues']);
    $rank = fn ($e) => isset($top[$e['league']['id']]) ? array(0, $e['ts'], -$e['hot']) : array(1, -$e['hot'], $e['ts']);
    usort($items, fn ($a, $b) => $rank($a) <=> $rank($b));
    return s242_list($items, $now);
}

function s242_away_from(int $ts): string
{
    $min = max(0, intdiv($ts - time(), 60));
    return $min >= 60 ? intdiv($min, 60) . ' giờ ' . ($min % 60 ? $min % 60 . ' phút' : '') : $min . ' phút';
}

function s242_big_ticket(array $e): string
{
    $team = fn (array $t) => '<span class="s242-ticket-team">' . s242_logo($t, 76) . '<b>' . esc_html($t['name']) . '</b></span>';
    $meta = array_filter(array($e['round'], $e['venue']));
    return s242_event_open($e, 's242-ticket-big') . '<span class="s242-ticket-stub"><small>' . esc_html(s242_day_label(s242_time('Y-m-d', $e['ts']))) . '</small><time datetime="' . esc_attr(s242_time('c', $e['ts'])) . '">' . s242_time('H:i', $e['ts']) . '</time><small>Còn ' . esc_html(trim(s242_away_from($e['ts']))) . '</small></span><span class="s242-ticket-body"><span class="s242-ticket-league">' . s242_league_mark($e['league']) . esc_html($e['league']['name']) . '</span><span class="s242-ticket-pair">' . $team($e['home']) . '<i>gặp</i>' . $team($e['away']) . '</span><span class="s242-ticket-meta">' . esc_html(implode(' · ', $meta)) . '</span></span><span class="s242-ticket-tail"><span>Vé đầu hàng</span>' . ($e['url'] !== '' ? '<b>Mở trang trận' . s242_icon('go', 18) . '</b>' : '') . '</span>' . s242_event_close($e);
}

function s242_queue_stub(array $e): string
{
    return s242_event_open($e, 's242-tear') . '<time datetime="' . esc_attr(s242_time('c', $e['ts'])) . '">' . s242_time('H:i', $e['ts']) . '</time><span class="s242-tear-teams">' . s242_logo($e['home'], 26) . s242_logo($e['away'], 26) . '</span><b>' . esc_html($e['home']['name']) . '</b><b>' . esc_html($e['away']['name']) . '</b><small>' . esc_html((s242_time('Y-m-d', $e['ts']) === s242_day() ? '' : s242_weekday(s242_time('Y-m-d', $e['ts'])) . ', ') . $e['league']['name']) . '</small>' . s242_event_close($e);
}

function s242_seats(array $events): string
{
    $rows = array();
    foreach ($events as $e) {
        $rows[s242_time('Y-m-d H', $e['ts'])][] = $e;
    }
    ksort($rows);
    $top = array_flip(S242_SITE['top_leagues']);
    $html = '';
    foreach ($rows as $hour => $items) {
        $seats = '';
        foreach (array_slice($items, 0, 30) as $i => $e) {
            $name = s242_time('H:i', $e['ts']) . ' ' . $e['home']['name'] . ' gặp ' . $e['away']['name'] . ', ' . $e['league']['name'];
            $seats .= '<li>' . ($e['url'] !== '' ? '<a' : '<span') . ' class="s242-seat' . (isset($top[$e['league']['id']]) ? ' s242-seat-top' : '') . '"' . ($e['url'] !== '' ? ' href="' . esc_url($e['url']) . '"' : '') . ' data-seat="' . esc_attr($name) . '" aria-label="' . esc_attr($name) . '">' . ($i + 1) . ($e['url'] !== '' ? '</a>' : '</span>') . '</li>';
        }
        $html .= '<li class="s242-seat-row"><b>' . (int) substr($hour, -2) . ' giờ</b><ol>' . $seats . '</ol><small>' . count($items) . ' trận</small></li>';
    }
    return $html === '' ? '' : '<div class="s242-seats"><p class="s242-seat-say" data-seat-say>Mỗi hàng là một giờ, mỗi ghế là một trận. Ghế cam thuộc tám giải lớn. Rê hoặc chạm vào ghế để đọc tên trận.</p><ol class="s242-seat-map">' . $html . '</ol></div>';
}

function s242_ui_event(array $e): string
{
    $team = fn (array $t) => '<span class="s242-slip-team' . ($t['win'] ? ' s242-slip-won' : '') . '">' . s242_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    $day = s242_time('Y-m-d', $e['ts']);
    return s242_event_open($e, 's242-slip') . '<span class="s242-slip-stub"><b>' . esc_html($e['state'] === 'ns' ? s242_time('H:i', $e['ts']) : $e['label']) . '</b><small>' . esc_html($day === s242_day() ? ($e['state'] === 'ns' ? 'Hôm nay' : s242_time('H:i', $e['ts'])) : s242_time('d/m', $e['ts'])) . '</small></span><span class="s242-slip-body">' . $team($e['home']) . $team($e['away']) . '</span>' . s242_event_close($e);
}

function s242_torn(array $stories): string
{
    $html = '';
    foreach ($stories as $s) {
        $e = $s['event'];
        $title = $e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($s['title']) . '</a>' : esc_html($s['title']);
        $html .= '<li><b class="s242-torn-score">' . esc_html(s242_event_score($e)) . '</b><div><h3>' . $title . '</h3><p>' . esc_html($s['text']) . '</p></div></li>';
    }
    return $html === '' ? '' : '<ul class="s242-torn">' . $html . '</ul>';
}

function s242_poster_text(string $title): array
{
    $parts = array_values(array_filter(array_map('trim', preg_split('/[|｜]/u', (string) preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', '', $title)) ?: array())));
    $head = $parts[0] ?? $title;
    if (!preg_match('/^highlights?[\s:]*(.+)$/iu', $head, $m)) {
        return array($head, '');
    }
    $short = array('Fc' => 'FC', 'Shb' => 'SHB', 'Cahn' => 'CAHN', 'Slna' => 'SLNA', 'Tp.hcm' => 'TP.HCM');
    return array(strtr(mb_strtoupper($m[1]) === $m[1] ? mb_convert_case($m[1], MB_CASE_TITLE) : $m[1], $short + array(' - ' => ' gặp ')), $parts[1] ?? '');
}

function s242_video_card(array $v, string $class = ''): string
{
    [$head, $more] = s242_poster_text($v['title']);
    return '<article class="s242-video' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><button type="button" class="s242-video-open" data-video="' . esc_attr($v['id']) . '" data-title="' . esc_attr($v['title']) . '" aria-label="' . esc_attr('Mở video ' . $head) . '"><img src="' . esc_url($v['image']) . '" alt="" width="320" height="180" loading="lazy" decoding="async"><span class="s242-video-play">' . s242_icon('play', 18) . esc_html($v['length']) . '</span></button><div class="s242-video-text"><h3 class="s242-video-title">' . esc_html($head) . '</h3>' . ($more !== '' ? '<p>' . esc_html($more) . '</p>' : '') . '<time class="s242-video-day" datetime="' . esc_attr(s242_time('c', $v['ts'])) . '">Đăng ngày ' . esc_html(s242_time('d/m/Y', $v['ts'])) . '</time></div></article>';
}

function s242_ui_post(array $p): string
{
    return '<article class="s242-notice"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s242_time('c', $p['ts'])) . '">' . esc_html(s242_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s242_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s242-folio-head">' . s242_crumbs() . '<h1 class="s242-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s242-folio-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s242_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s242-pass-team">' . s242_logo($t, 64) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2><strong>' . esc_html($t['score'] === '' ? '' : (string) $t['score']) . '</strong></div>';
    $facts = array_filter(array('Vòng' => (string) preg_replace('/^Vòng (?=\d)/u', '', $e['round']), 'Sân' => $e['venue'], 'Trọng tài' => $m['referee'], 'Ghi chú' => $e['note']));
    $list = '';
    foreach ($facts as $name => $value) {
        $list .= '<div><dt>' . esc_html($name) . '</dt><dd>' . esc_html($value) . '</dd></div>';
    }
    return '<div class="s242-pass s242-is-' . esc_attr($e['state']) . '"><div class="s242-pass-stub"><span>' . esc_html(s242_day_label(s242_time('Y-m-d', $e['ts']))) . '</span><b>' . s242_time('H:i', $e['ts']) . '</b><span>' . esc_html($e['state'] === 'ns' ? 'Chưa đá' : $e['label']) . '</span></div><div class="s242-pass-body"><p class="s242-pass-league">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</p>' . $side($e['home']) . $side($e['away']) . ($list !== '' ? '<dl>' . $list . '</dl>' : '') . '</div></div>';
}

add_action('s242_content_imported', static function () {
    $copy = array(
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s242_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s242_intro_added', 1);
        }
    }
});
