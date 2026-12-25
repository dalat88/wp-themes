<?php
defined('ABSPATH') || exit;

function s244_big_first(array $a, array $b): int
{
    $top = array_flip(S244_SITE['top_leagues']);
    return array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot'], $a['ts']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot'], $b['ts']);
}

function s244_scores_for(array $clips): array
{
    $want = array_fill_keys(array_column($clips, 'id'), true);
    $out = array();
    foreach (array(0, -1, -2) as $shift) {
        $items = s244_event_pick(s244_fb_day(s244_day($shift))['items'], 'ft');
        usort($items, 's244_big_first');
        foreach (array_slice($items, 0, 40) as $e) {
            foreach (s244_clips_of($e, 2) as $v) {
                if (isset($want[$v['id']])) {
                    $out[$v['id']] ??= $e;
                }
            }
        }
    }
    return $out;
}

function s244_film_text(array $v): array
{
    $parts = array_values(array_filter(array_map('trim', preg_split('/[|｜]/u', (string) preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', '', $v['title'])) ?: array())));
    $head = (string) preg_replace('/^(?:highlights?|trực tiếp)\b[\s:]*/iu', '', $parts[0] ?? $v['title']);
    $more = preg_match('/focus cam|interview/iu', $parts[1] ?? '') ? '' : ($parts[1] ?? '');
    if (preg_match('/highlight/iu', $v['title']) && mb_strtoupper($head) === $head) {
        $head = strtr(mb_convert_case($head, MB_CASE_TITLE), array('Fc' => 'FC', 'Shb' => 'SHB', 'Cahn' => 'CAHN', ' - ' => ' – '));
    }
    return array($head !== '' ? $head : $v['title'], $more);
}

function s244_frame(array $v, int $i, int $all, ?array $e): string
{
    [$head, $more] = s244_film_text($v);
    $no = sprintf('%02d', $i + 1);
    $score = $e ? '<p class="s244-frame-score"><b>' . esc_html(s244_event_score($e)) . '</b>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">Số liệu trận</a>' : '<span>' . esc_html($e['league']['name']) . '</span>') . '</p>' : '';
    return '<article class="s244-frame" data-frame="' . $no . '"><div class="s244-frame-cell"><span class="s244-frame-edge" aria-hidden="true">' . $no . 'A</span>' . s244_video_button(array('image' => str_replace('mqdefault', 'hqdefault', $v['image'])) + $v, $head, $i ? 'lazy' : 'eager') . '</div><div class="s244-frame-note"><p class="s244-frame-count">Khung ' . $no . ' trên ' . sprintf('%02d', $all) . '</p><h2>' . esc_html($head) . '</h2>' . ($more !== '' ? '<p class="s244-frame-more">' . esc_html($more) . '</p>' : '') . $score . '<p class="s244-frame-time">' . esc_html($v['length']) . ' phút, đăng <time datetime="' . esc_attr(s244_time('c', $v['ts'])) . '">' . esc_html(s244_time('H:i d/m/Y', $v['ts'])) . '</time></p></div></article>';
}

function s244_video_button(array $v, string $head, string $load = 'lazy'): string
{
    return '<button type="button" class="s244-video-open" data-video="' . esc_attr($v['id']) . '" data-title="' . esc_attr($v['title']) . '" aria-label="' . esc_attr('Chạy phim ' . $head) . '"><img src="' . esc_url($v['image']) . '" alt="" width="320" height="180" loading="' . $load . '" decoding="async"><span class="s244-video-play">' . s244_icon('play', 24) . '</span><span class="s244-video-time">' . esc_html($v['length']) . '</span></button>';
}

function s244_video_card(array $v, string $class = ''): string
{
    [$head] = s244_film_text($v);
    return '<article class="s244-video' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><div class="s244-video-strip">' . s244_video_button($v, $head) . '</div><h3 class="s244-video-title">' . esc_html($head) . '</h3><time class="s244-video-day" datetime="' . esc_attr(s244_time('c', $v['ts'])) . '">' . esc_html(s244_time('d/m/Y', $v['ts'])) . '</time></article>';
}

function s244_ui_event(array $e): string
{
    $team = fn (array $t) => '<span class="s244-still-team' . ($t['win'] ? ' s244-still-won' : '') . '"><span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    $day = s244_time('Y-m-d', $e['ts']);
    $side = $e['state'] === 'ns' ? s244_time('H:i', $e['ts']) : $e['label'];
    return s244_event_open($e, 's244-still') . '<span class="s244-still-edge"><b>' . esc_html($side) . '</b><span>' . esc_html($day === s244_day() ? 'Hôm nay' : s244_time('d/m', $e['ts'])) . '</span></span>' . $team($e['home']) . $team($e['away']) . '<small>' . esc_html($e['league']['name']) . '</small>' . s244_event_close($e);
}

function s244_ui_post(array $p): string
{
    return '<article class="s244-cue"><time datetime="' . esc_attr(s244_time('c', $p['ts'])) . '">' . esc_html(s244_time('d/m', $p['ts'])) . '</time><div><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></div></article>';
}

function s244_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s244-document-head">' . s244_crumbs() . '<div class="s244-tablet"><h1 class="s244-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s244-document-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s244_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s244-take-team">' . s244_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s244-take s244-is-' . esc_attr($e['state']) . '"><div class="s244-take-in">' . $side($e['home']) . '<p class="s244-take-mid"><strong>' . esc_html($e['state'] === 'ns' ? s244_time('H:i', $e['ts']) : s244_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s244_day_label(s244_time('Y-m-d', $e['ts'])) : $e['label']) . '</span></p>' . $side($e['away']) . '</div><p class="s244-take-meta">' . esc_html(implode(' / ', $meta)) . '</p></div>';
}
