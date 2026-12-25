<?php
defined('ABSPATH') || exit;

function s128_shirt(array $t, string $kind): string
{
    return '<span class="s128-shirt s128-shirt-' . $kind . '"><svg viewBox="0 0 80 78" aria-hidden="true"><path d="M27 8 8 17 2 36l13 6 4-6v38h42V36l4 6 13-6-6-19L53 8q-13 11-26 0z"/></svg>' . s128_logo($t, 28) . '</span>';
}

function s128_ui_event(array $e): string
{
    $score = s128_event_score($e);
    $open = $score === '–';
    $side = fn (array $t, string $kind) => '<span class="s128-peg' . ($t['win'] ? ' s128-peg-won' : '') . '">' . s128_shirt($t, $kind) . '<span class="s128-peg-name">' . esc_html($t['name']) . '</span></span>';
    return s128_event_open($e, 's128-hang') . $side($e['home'], 'home') . '<span class="s128-hang-mid"><b>' . esc_html($open ? s128_time('H:i', $e['ts']) : $score) . '</b><small>' . esc_html($e['state'] === 'ns' ? s128_time('d/m', $e['ts']) : ($e['state'] === 'ft' ? 'Hết giờ ' . s128_time('d/m', $e['ts']) : $e['label'])) . '</small></span>' . $side($e['away'], 'away') . s128_event_close($e);
}

function s128_ui_post(array $p): string
{
    return '<article class="s128-paper"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3>' . ($p['lead'] !== '' ? '<p class="s128-paper-text">' . esc_html($p['lead']) . '</p>' : '') . '<p class="s128-paper-foot">' . esc_html($p['cat']) . ', <time datetime="' . esc_attr(s128_time('c', $p['ts'])) . '">' . esc_html(s128_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s128_room(int $league): array
{
    $teams = s128_fb_teams($league);
    $order = array();
    foreach (s128_fb_table($league)['items'] as $g) {
        foreach ($g['rows'] as $r) {
            $order[$r['team']['id']] = (int) $r['rk'];
        }
    }
    $items = array_values(array_filter($teams['items'], fn ($t) => $t['pl'] > 0));
    usort($items, fn ($a, $b) => array($order[$a['team']['id']] ?? 99, $b['gf']) <=> array($order[$b['team']['id']] ?? 99, $a['gf']));
    return array('items' => array_slice($items, 0, 20), 'league' => $teams['league']['name']);
}

function s128_locker(array $t, int $rank, bool $open): string
{
    $team = $t['team'];
    $rows = '';
    foreach (array('Ghi' => s128_number($t['gf'] / $t['pl'], 2), 'Thủng' => s128_number($t['ga'] / $t['pl'], 2), 'Sạch lưới' => $t['clean'], 'Nhà' => implode('-', $t['home']), 'Khách' => implode('-', $t['away'])) as $key => $value) {
        $rows .= '<div><dt>' . $key . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<details class="s128-locker"' . ($open ? ' open' : '') . '><summary class="s128-door"><span class="s128-door-rank">' . $rank . '</span><span class="s128-door-vents" aria-hidden="true"></span>' . s128_logo($team, 56) . '<span class="s128-door-plate">' . esc_html($team['name']) . '</span><span class="s128-door-lock" aria-hidden="true"></span></summary><div class="s128-inside"><p class="s128-inside-name">' . esc_html($team['name']) . '</p><dl>' . $rows . '</dl>' . ($team['url'] !== '' ? '<a href="' . esc_url($team['url']) . '" aria-label="' . esc_attr('Xem trang đội ' . $team['name']) . '">Xem đội</a>' : '') . '</div></details>';
}

function s128_boards(): array
{
    $all = array();
    foreach (array_diff(S128_SITE['top_leagues'], array(2, 3)) as $id) {
        foreach (s128_fb_teams((int) $id)['items'] as $t) {
            if ($t['pl'] > 5) {
                $streak = 0;
                foreach (array_reverse($t['form']) as $f) {
                    if ($f['r'] === 'L') {
                        break;
                    }
                    $streak++;
                }
                $all[] = array('attack' => $t['gf'] / $t['pl'], 'wall' => -$t['ga'] / $t['pl'], 'clean' => $t['clean'] / $t['pl'], 'streak' => $streak) + $t;
            }
        }
    }
    if (count($all) < 8) {
        return array();
    }
    $pick = function (string $key, callable $show) use ($all): array {
        usort($all, fn ($a, $b) => $b[$key] <=> $a[$key]);
        return array_map(fn ($t) => array($t['team'], $show($t)), array_slice($all, 0, 5));
    };
    return array(
        array('Ghi nhiều', 'Bàn mỗi trận', $pick('attack', fn ($t) => s128_number($t['attack'], 2))),
        array('Thủng ít', 'Bàn thua mỗi trận', $pick('wall', fn ($t) => s128_number(-$t['wall'], 2))),
        array('Sạch lưới', 'Phần trăm số trận', $pick('clean', fn ($t) => round(100 * $t['clean']) . '%')),
        array('Chưa thua', 'Số trận liền tới nay', $pick('streak', fn ($t) => (string) $t['streak'])),
    );
}

function s128_top_next(int $max): array
{
    $top = array_flip(S128_SITE['top_leagues']);
    $items = array_values(array_filter(s128_fb_hot(1000)['items'], fn ($e) => $e['state'] === 'ns' && isset($top[$e['league']['id']])));
    usort($items, fn ($a, $b) => array(s128_time('Y-m-d', $a['ts']), -$a['hot']) <=> array(s128_time('Y-m-d', $b['ts']), -$b['hot']));
    return array_slice($items, 0, $max);
}

function s128_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s128-sheetpage-head"><div class="s128-sheetpage-plate">' . s128_crumbs() . '<h1 class="s128-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s128-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}
