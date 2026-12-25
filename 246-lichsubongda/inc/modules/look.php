<?php
defined('ABSPATH') || exit;

const S300_ROLLS = array(
    1 => array(2010 => 2010, 2014 => 2014, 2018 => 2018, 2022 => 2022, 2026 => 2026),
    4 => array(2016 => 2016, 2020 => 2020, 2024 => 2024),
    2 => array(2026 => 2025),
);

function s300_rolls_ready(): array
{
    $paths = array();
    foreach (S300_ROLLS as $league => $seasons) {
        foreach ($seasons as $season) {
            $paths[] = "football/leagues/$league/$season.json";
        }
    }
    return $paths;
}

function s300_rolls(): array
{
    $all = array();
    foreach (S300_CHAMPIONS as $name => [$league, $rows]) {
        $rows = array_map(fn ($r) => array($r[0], $r[1], ''), $rows);
        foreach (S300_ROLLS[$league] as $year => $season) {
            $final = s300_final_now($league, $season);
            if ($final) {
                $score = (string) preg_replace_callback('/(\d+)\s*-\s*(\d+)/', fn ($m) => max($m[1], $m[2]) . '-' . min($m[1], $m[2]), $final[2]);
                $names = array_map(fn ($n) => str_replace('Paris Saint Germain', 'Paris Saint-Germain', s300_team_name($n)), array($final[0], $final[1]));
                $rows[$year] = array($rows[$year][0] ?? $names[0], $rows[$year][1] ?? $names[1], $score);
            }
        }
        ksort($rows);
        $all[$name] = $rows;
    }
    return $all;
}

function s300_chop(string $name, string $kind = 'full'): string
{
    return '<span class="s300-chop s300-chop-' . $kind . '">' . esc_html($name) . '</span>';
}

function s300_tally(array $rows, int $max = 20): string
{
    $teams = array();
    foreach ($rows as $year => [$first]) {
        $teams[str_replace('Tây Đức', 'Đức', $first)][] = $year;
    }
    uasort($teams, fn ($a, $b) => array(count($b), max($b)) <=> array(count($a), max($a)));
    $html = '';
    foreach (array_slice($teams, 0, $max, true) as $team => $years) {
        $html .= '<li><b>' . esc_html((string) $team) . '</b><span>' . implode('', array_map(fn ($y) => '<i>' . $y . '</i>', $years)) . '</span></li>';
    }
    return '<ol class="s300-tally">' . $html . '</ol>';
}

function s300_ui_event(array $e): string
{
    $open = $e['home']['score'] === '';
    $name = fn (array $t) => '<span class="s300-annal-team' . ($t['win'] ? ' s300-annal-won' : '') . '">' . s300_logo($t, 24) . '<b>' . esc_html($t['name']) . '</b></span>';
    $round = $e['league']['name'] . ($e['round'] !== '' ? ', ' . preg_replace('/ lượt$/u', '', s300_small_first($e['round'])) : '');
    return s300_event_open($e, 's300-annal') . '<time class="s300-annal-day" datetime="' . esc_attr(s300_time('c', $e['ts'])) . '"><b>' . s300_time('d/m', $e['ts']) . '</b> <small>' . ($e['ts'] < strtotime('-200 days') ? s300_time('Y', $e['ts']) : s300_time('H:i', $e['ts'])) . '</small></time><span class="s300-annal-line">' . $name($e['home']) . ' <strong>' . esc_html($open ? 'gặp' : str_replace(' ', '', s300_event_score($e, '-'))) . '</strong> ' . $name($e['away']) . '<small>' . esc_html($round) . ($e['state'] === 'live' || $e['state'] === 'off' ? ' <em>' . esc_html($e['label']) . '</em>' : '') . '</small></span>' . s300_event_close($e);
}

function s300_ui_post(array $p): string
{
    return '<article class="s300-leaf"><time datetime="' . esc_attr(s300_time('c', $p['ts'])) . '">' . s300_time('d/m/Y', $p['ts']) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . '</p></article>';
}

function s300_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s300-document-head"><div class="s300-document-sheet">' . s300_crumbs() . '<h1 class="s300-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s300-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s300_view_champions(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    S300_Feed::many(s300_rolls_ready());
    $html = '';
    foreach (s300_rolls() as $name => $rows) {
        $out = array();
        foreach (array_reverse($rows, true) as $year => [$first, $second, $score]) {
            $out[] = array((string) $year, s300_chop($first, $name === 'Euro' ? 'line' : 'full'), esc_html($second), esc_html($score !== '' ? $score : '–'));
        }
        $html .= s300_section((string) $name, '<div class="s300-ledger"><div><h3>Số lần đóng triện</h3>' . s300_tally($rows) . '</div><div>' . s300_table(array('Năm', 'Vô địch', 'Á quân', 'Tỷ số'), $out) . '</div></div>');
    }
    return array('html' => $html . '<p class="s300-clue">Danh hiệu của Tây Đức được cộng vào Đức. Tỷ số chỉ ghi cho các trận chung kết có trong nguồn dữ liệu của trang.</p>', 'ttl' => DAY_IN_SECONDS);
}
