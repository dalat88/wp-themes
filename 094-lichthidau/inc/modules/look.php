<?php
defined('ABSPATH') || exit;

const S212_LINES = array(39 => 'NHA', 2 => 'C1', 140 => 'TBN', 135 => 'ITA', 78 => 'GER', 61 => 'FRA', 3 => 'C2', 340 => 'VL');

function s212_line_mark(array $league): string
{
    $code = S212_LINES[$league['id']] ?? '';
    return $code !== '' ? '<i class="s212-thread s212-thread-' . (int) $league['id'] . '">' . $code . '</i>' : '<i class="s212-thread s212-thread-flag">' . s212_league_mark($league) . '</i>';
}

function s212_run_state(array $e): string
{
    if ($e['state'] === 'ns') {
        $left = (int) ceil(($e['ts'] - time()) / 60);
        return $left > 0 && $left <= 120 ? 'Còn ' . $left . ' phút' : ($e['label'] === 'Chưa xếp giờ' ? $e['label'] : 'Chưa đá');
    }
    return $e['label'];
}

function s212_run_row(array $e, string $line): string
{
    $team = fn (array $t) => '<span class="s212-run-team' . ($t['win'] ? ' s212-run-won' : '') . '">' . esc_html($t['name']) . '</span>';
    $score = s212_event_score($e, '-');
    return s212_event_open($e, 's212-train')
        . '<time class="s212-train-time" datetime="' . esc_attr(s212_time('c', $e['ts'])) . '">' . s212_time('H:i', $e['ts']) . '</time>'
        . '<span class="s212-train-line">' . $line . '</span>'
        . '<span class="s212-train-teams">' . $team($e['home']) . '<b>' . esc_html($score) . '</b>' . $team($e['away']) . '</span>'
        . '<span class="s212-train-yard">' . esc_html(trim(explode(',', $e['venue'])[0])) . '</span>'
        . '<span class="s212-train-state">' . esc_html(s212_run_state($e)) . '</span>'
        . s212_event_close($e);
}

function s212_ui_event(array $e): string
{
    return s212_run_row($e, '<span class="s212-train-round">' . esc_html($e['round']) . '</span>');
}

function s212_ui_post(array $p): string
{
    return '<article class="s212-coverpic"><p><span>' . esc_html($p['cat']) . '</span><time datetime="' . esc_attr(s212_time('c', $p['ts'])) . '">' . s212_time('d/m/Y', $p['ts']) . '</time></p><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3></article>';
}

function s212_page_head(string $title, string $lead = '', string $side = ''): string
{
    $stops = s212_menu('main');
    $here = array_search(true, array_column($stops, 'here'), true);
    $near = '';
    foreach ($here === false ? array() : array('prev' => $stops[$here - 1] ?? null, 'next' => $stops[$here + 1] ?? null) as $way => $stop) {
        $near .= $stop ? '<a class="s212-stop-' . $way . '" href="' . esc_url($stop['url']) . '">' . s212_icon($way === 'prev' ? 'left' : 'right', 16) . '<span>' . esc_html($stop['label']) . '</span></a>' : '<span></span>';
    }
    return '<header class="s212-sheetpage-head">' . s212_crumbs() . '<div class="s212-stop"><h1 class="s212-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s212-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div><nav class="s212-stop-near" aria-label="Mục kế bên">' . $near . '</nav></header>';
}

function s212_minutes(string $day, array $items): string
{
    $hours = array();
    foreach ($items as $e) {
        $hours[(int) s212_time('G', $e['ts'])][] = $e;
    }
    ksort($hours);
    $rows = '';
    foreach ($hours as $hour => $set) {
        $cells = '';
        foreach ($set as $e) {
            $cells .= '<li>' . s212_event_open($e, 's212-minute') . '<b>' . s212_time('i', $e['ts']) . '</b>' . s212_line_mark($e['league']) . '<span>' . esc_html($e['home']['name']) . '<br>' . esc_html($e['away']['name']) . '</span>' . s212_event_close($e) . '</li>';
        }
        $rows .= '<tr><th scope="row">' . $hour . '</th><td><ul>' . $cells . '</ul></td></tr>';
    }
    return '<table class="s212-minutes"><caption><a href="' . esc_url(s212_view_link('fixtures', $day === s212_day() ? '' : $day)) . '">' . esc_html(s212_weekday($day)) . ' <small>' . s212_time('d/m', s212_day_ts($day)) . '</small></a></caption><thead><tr><th scope="col">Giờ</th><th scope="col">Phút bắt đầu</th></tr></thead><tbody>' . ($rows !== '' ? $rows : '<tr><th scope="row">–</th><td>Các giải lớn nghỉ ngày này.</td></tr>') . '</tbody></table>';
}
