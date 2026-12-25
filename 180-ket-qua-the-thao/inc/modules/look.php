<?php
defined('ABSPATH') || exit;

const S198_FAME = array('NBA', 'NHL', 'MLB', 'NFL', 'Premier League', 'La Liga', 'Serie A', 'Bundesliga', 'Ligue 1', 'UEFA', 'Copa del Rey', 'Pro League', 'Euroleague', 'KHL', 'Champions League', 'NCAA');
const S198_FAME_AT = array('', 'Mỹ', 'Anh', 'Tây Ban Nha', 'Ý', 'Đức', 'Pháp', 'Châu Âu', 'Quốc tế', 'Nga');

const S198_FAME_FOOTBALL = array(39 => 4, 140 => 5, 135 => 6, 78 => 7, 61 => 8, 2 => 9, 3 => 9, 848 => 9, 143 => 10, 667 => 100);

function s198_fame(array $e): int
{
    if ($e['sport'] === 'football') {
        return S198_FAME_FOOTBALL[(int) $e['league']['id']] ?? (in_array($e['league']['country'], S198_FAME_AT, true) ? 60 : 99);
    }
    if (!in_array($e['league']['country'], S198_FAME_AT, true)) {
        return 99;
    }
    foreach (S198_FAME as $i => $name) {
        if (str_starts_with($e['league']['name'], $name) && !preg_match('/ (W|II|U\d+)$/', $e['home']['name'])) {
            return $i;
        }
    }
    return 60;
}

function s198_margin(array $e): float
{
    return abs((float) $e['home']['score'] - (float) $e['away']['score']);
}

function s198_ui_event(array $e): string
{
    $gap = (float) $e['home']['score'] - (float) $e['away']['score'];
    if ($e['state'] === 'ft' && $gap !== 0.0) {
        $e['home']['win'] = $gap > 0;
        $e['away']['win'] = $gap < 0;
    }
    $pair = $e['away']['win'] ? array($e['away'], $e['home']) : array($e['home'], $e['away']);
    $won = $pair[0]['win'];
    $plate = $e['home']['score'] === '' ? '<b>' . esc_html(s198_event_hour($e)) . '</b>' : '<b>' . esc_html((string) $pair[0]['score']) . '</b><b>' . esc_html((string) $pair[1]['score']) . '</b>';
    $side = fn (array $t) => ($t['logo'] !== '' ? s198_logo($t, 18) : '') . esc_html($t['name']) . ($t['id'] === $e['home']['id'] || $e['sport'] === 'esports' ? '' : ' <small>(khách)</small>');
    $note = $e['state'] === 'ft' ? ($won ? ($gap === 0.0 && $e['sport'] === 'football' ? 'Luân lưu' : '') : 'Hoà') : ($e['state'] === 'ns' ? s198_time('d/m', $e['ts']) : $e['label']);
    return s198_event_open($e, 's198-plaque' . ($won ? ' s198-plaque-won' : '') . ($e['home']['score'] === '' ? ' s198-plaque-wait' : '')) . '<span class="s198-plaque-score">' . $plate . '</span><span class="s198-plaque-names"><strong>' . $side($pair[0]) . '</strong><em>' . $side($pair[1]) . '</em></span>' . ($note !== '' ? '<i>' . esc_html($note) . '</i>' : '') . s198_event_close($e);
}

function s198_ui_post(array $p): string
{
    return '<article class="s198-diploma"><a href="' . esc_url($p['url']) . '"><small>' . esc_html($p['cat']) . '</small><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s198_time('c', $p['ts'])) . '">' . esc_html(s198_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s198_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s198-sheetpage-head">' . s198_crumbs() . '<h1 class="s198-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s198-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s198_medal(string $text, string $class): string
{
    return '<svg class="s198-medal s198-medal-' . $class . '" viewBox="0 0 120 150" width="120" height="150" aria-hidden="true"><path class="s198-medal-left" d="M22 0h30l22 58H46z"/><path class="s198-medal-right" d="M98 0H68L46 58h28z"/><circle class="s198-medal-disc" cx="60" cy="98" r="48"/><circle class="s198-medal-ring" cx="60" cy="98" r="40"/><text x="60" y="112" text-anchor="middle">' . esc_html($text) . '</text></svg>';
}

function s198_by_sport(array $events): array
{
    $sets = array();
    foreach ($events as $e) {
        $sets[$e['sport']][] = $e;
    }
    uasort($sets, fn ($a, $b) => count($b) <=> count($a));
    return $sets;
}

function s198_podium(array $sets): string
{
    $html = '';
    $place = array('gold', 'silver', 'bronze');
    $i = 0;
    foreach (array_slice($sets, 0, 3, true) as $sport => $items) {
        usort($items, fn ($a, $b) => array(s198_fame($a), -$a['ts']) <=> array(s198_fame($b), -$b['ts']));
        $rows = '';
        foreach (array_slice($items, 0, 6 - $i) as $e) {
            $rows .= '<li><small>' . esc_html(trim($e['league']['name'] . ', ' . $e['league']['country'], ', ')) . '</small>' . s198_ui_event($e) . '</li>';
        }
        $html .= '<section class="s198-step s198-step-' . $place[$i] . '"><header>' . s198_medal((string) ($i + 1), $place[$i]) . '<h2>' . esc_html(S198_SPORTS[$sport][0]) . '</h2><p><b>' . count($items) . '</b> trận đã xong</p></header><ol>' . $rows . '</ol></section>';
        $i++;
    }
    return '<div class="s198-podium">' . $html . '</div>';
}

function s198_tally(array $sets): string
{
    $rows = array();
    $i = 0;
    foreach ($sets as $sport => $items) {
        $home = count(array_filter($items, fn ($e) => $e['home']['win']));
        $away = count(array_filter($items, fn ($e) => $e['away']['win']));
        $sum = array_sum(array_map(fn ($e) => (float) $e['home']['score'] + (float) $e['away']['score'], $items));
        $rows[] = array(++$i . '. ' . esc_html(S198_SPORTS[$sport][0]), (string) $home, (string) $away, (string) (count($items) - $home - $away), '<b>' . count($items) . '</b>', s198_number($sum / count($items), 1) . ' ' . esc_html(S198_SPORTS[$sport][1]));
    }
    return s198_table(array('Môn', 'Chủ nhà thắng', 'Khách thắng', 'Hoà', 'Tổng trận', 'Trung bình mỗi trận'), $rows, 's198-tally');
}

function s198_records(array $sets): string
{
    $html = '';
    foreach ($sets as $sport => $items) {
        usort($items, fn ($a, $b) => s198_margin($b) <=> s198_margin($a));
        $e = $items[0];
        if (s198_margin($e) <= 0) {
            continue;
        }
        $html .= '<li><p><b>' . s198_number(s198_margin($e)) . '</b><span>' . esc_html(S198_SPORTS[$sport][1]) . ' cách biệt</span></p><div><h3>' . esc_html(S198_SPORTS[$sport][0]) . '</h3>' . s198_ui_event($e) . '</div></li>';
    }
    return '<ol class="s198-records">' . $html . '</ol>';
}

function s198_sport_box(string $key, string $name, array $items, bool $open): string
{
    return '<details class="s198-sport" data-sport="' . esc_attr($key) . '"' . ($open ? ' open' : '') . '><summary><h2 class="s198-sport-name">' . esc_html($name) . '</h2><span>' . count($items) . ' trận</span></summary><div class="s198-sport-in">' . s198_groups($items) . '</div></details>';
}

function s198_sport_groups(array $events): string
{
    $html = '';
    foreach (s198_by_sport($events) as $sport => $items) {
        $html .= s198_sport_box((string) $sport, S198_SPORTS[$sport][0], $items, $html === '');
    }
    return $html;
}

function s198_game_groups(array $events): string
{
    $html = '';
    foreach (array_count_values(array_column($events, 'game')) as $game => $n) {
        $html .= s198_sport_box((string) $game, S198_GAMES[$game][2] ?? 'Game khác', array_values(array_filter($events, fn ($e) => $e['game'] === $game)), $html === '');
    }
    return $html;
}

function s198_sport_league_table(array $events): string
{
    $sets = array();
    foreach (s198_sp_leagues($events) as $l) {
        if ($l['done'] > 0) {
            $sets[$l['sport']][] = $l;
        }
    }
    uasort($sets, fn ($a, $b) => count($b) <=> count($a));
    $html = '';
    foreach ($sets as $sport => $leagues) {
        [$name, $unit] = S198_SPORTS[$sport];
        $rows = array_map(fn ($l) => array('<span class="s198-priceone-name"><b>' . esc_html($l['league']['name']) . '</b><small>' . esc_html($l['league']['country']) . '</small></span>', (string) $l['done'], s198_number($l['points'] / $l['done'], 1), s198_number($l['margin'] / $l['done'], 1), round(100 * $l['home'] / $l['done']) . '%'), $leagues);
        $html .= '<details class="s198-sport"' . ($html === '' ? ' open' : '') . '><summary><h3 class="s198-sport-name">' . esc_html($name) . '</h3><span>' . count($leagues) . ' giải có kết quả</span></summary>' . s198_table(array('Giải', 'Đã xong', 'Tổng ' . $unit . ' mỗi trận', 'Cách biệt', 'Chủ nhà thắng'), $rows) . '</details>';
    }
    return $html;
}
