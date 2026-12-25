<?php
defined('ABSPATH') || exit;

const S285_HUD = array('goals' => 'Bàn thắng', 'assists' => 'Kiến tạo', 'rate' => 'Bàn mỗi 90 phút', 'apps' => 'Số trận', 'mins' => 'Số phút');

function s285_hud_ids(): array
{
    return array_slice(array_values(array_diff(array_map('intval', S285_SITE['top_leagues']), array(2, 3, 340))), 0, 3);
}

function s285_hud_ready(int $matches): void
{
    $info = s285_fb_leagues()['items'];
    $paths = array();
    foreach (s285_hud_ids() as $id) {
        if (!empty($info[$id]['season'])) {
            $paths[] = "football/leagues/$id/{$info[$id]['season']}.json";
        }
        $paths[] = "football/standings/$id.json";
    }
    $top = array_flip(S285_SITE['top_leagues']);
    $items = s285_event_pick(s285_fb_day(s285_day())['items'], 'ft');
    usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot']));
    S285_Feed::many(array_merge($paths, array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', array_slice($items, 0, $matches))));
}

function s285_hud_rate(array $p): float
{
    return (int) $p['mins'] > 0 ? 90 * (int) $p['goals'] / (int) $p['mins'] : 0.0;
}

function s285_hud_tier(int $rank): string
{
    return $rank <= 3 ? 'S' : ($rank <= 10 ? 'A' : 'B');
}

function s285_hud_sets(): array
{
    $out = array();
    foreach (s285_hud_ids() as $id) {
        $list = s285_fb_scorers($id);
        if ($list['items']) {
            $name = $list['league']['name'];
            $out[] = array('name' => $name, 'items' => array_map(fn ($p, $i) => array('lid' => $id, 'rank' => $i + 1, 'league' => $name, 'rate' => s285_hud_rate($p)) + $p, $list['items'], array_keys($list['items'])));
        }
    }
    return $out;
}

function s285_hud_people(array $sets): array
{
    $all = $sets ? array_merge(...array_column($sets, 'items')) : array();
    usort($all, fn ($a, $b) => array((int) $b['goals'], (int) $b['assists'], (int) $a['mins']) <=> array((int) $a['goals'], (int) $a['assists'], (int) $b['mins']));
    return $all;
}

function s285_hud_max(array $people): array
{
    $out = array();
    foreach (array_keys(S285_HUD) as $k) {
        $out[$k] = max(0.01, ...array_map('floatval', array_column($people, $k) ?: array(0)));
    }
    return $out;
}

function s285_hud_value(string $key, $v): string
{
    return s285_number((float) $v, $key === 'rate' ? 2 : 0);
}

function s285_hud_face(array $p, int $size): string
{
    return $p['photo'] !== '' ? '<img class="s285-face" src="' . esc_url($p['photo']) . '" alt="" width="' . $size . '" height="' . $size . '" decoding="async">' : '<span class="s285-face s285-face-none" aria-hidden="true">' . s285_icon('user', (int) ($size / 2)) . '</span>';
}

function s285_hud_data(array $p): string
{
    $set = array('data-name' => $p['name'], 'data-club' => $p['club']['name'], 'data-league' => $p['league'], 'data-tier' => s285_hud_tier((int) $p['rank']), 'data-rank' => $p['rank'], 'data-photo' => $p['photo']);
    foreach (array_keys(S285_HUD) as $k) {
        $set['data-' . $k] = round((float) $p[$k], 4);
    }
    return implode(' ', array_map(fn ($k, $v) => $k . '="' . esc_attr((string) $v) . '"', array_keys($set), $set));
}

function s285_hud_bar(string $key, float $v, float $max, string $tone = ''): string
{
    return '<svg class="s285-gauge' . ($tone !== '' ? ' s285-gauge-' . $tone : '') . '" viewBox="0 0 100 10" preserveAspectRatio="none" aria-hidden="true"><rect class="s285-gauge-bed" width="100" height="10"/><rect class="s285-gauge-on" data-bar="' . $key . '" width="' . round(100 * min($v, $max) / $max, 1) . '" height="10"/></svg>';
}

function s285_hud_profile(array $p, array $max): string
{
    $rows = '';
    foreach (S285_HUD as $k => $label) {
        $rows .= '<div><dt>' . esc_html($label) . '</dt><dd data-val="' . $k . '">' . esc_html(s285_hud_value($k, $p[$k])) . '</dd>' . s285_hud_bar($k, (float) $p[$k], $max[$k]) . '</div>';
    }
    return '<div class="s285-profile" data-max="' . esc_attr((string) wp_json_encode($max)) . '" aria-live="polite"><div class="s285-profile-id"><span class="s285-profile-shot">' . ($p['photo'] !== '' ? '<img data-photo src="' . esc_url($p['photo']) . '" alt="" width="150" height="150">' : s285_icon('user', 80)) . '</span><div><p><b class="s285-tier" data-val="tier">' . s285_hud_tier((int) $p['rank']) . '</b> Hạng <span data-val="rank">' . (int) $p['rank'] . '</span>, <span data-val="league">' . esc_html($p['league']) . '</span></p><h2 data-val="name">' . esc_html($p['name']) . '</h2><p data-val="club">' . esc_html($p['club']['name']) . '</p></div></div><dl>' . $rows . '</dl><a class="s285-profile-go" data-go href="' . esc_url(s285_player_url($p['lid'], $p)) . '">Mở hồ sơ đầy đủ</a></div>';
}

function s285_hud_duel(array $people, array $sets, array $max): string
{
    $pair = array($people[0], $people[1]);
    $pick = function (int $side) use ($sets, $pair): string {
        $html = '';
        foreach ($sets as $set) {
            $html .= '<optgroup label="' . esc_attr($set['name']) . '">';
            foreach ($set['items'] as $p) {
                $html .= '<option ' . s285_hud_data($p) . ($p['lid'] === $pair[$side]['lid'] && $p['id'] === $pair[$side]['id'] ? ' selected' : '') . '>' . esc_html($p['name'] . ', ' . $p['club']['name']) . '</option>';
            }
            $html .= '</optgroup>';
        }
        return '<div class="s285-pair-side"><img data-side-photo="' . $side . '" src="' . esc_url($pair[$side]['photo']) . '" alt="" width="84" height="84"><label><span>' . ($side ? 'Người bên phải' : 'Người bên trái') . '</span><select data-side="' . $side . '" autocomplete="off">' . $html . '</select></label></div>';
    };
    $rows = '';
    foreach (S285_HUD as $k => $label) {
        $v = array((float) $pair[0][$k], (float) $pair[1][$k]);
        $rows .= '<li data-row="' . $k . '"><b class="' . ($v[0] > $v[1] ? 's285-ahead' : '') . '">' . esc_html(s285_hud_value($k, $v[0])) . '</b>' . s285_hud_bar($k, $v[0], $max[$k], 'left') . '<span>' . esc_html($label) . '</span>' . s285_hud_bar($k, $v[1], $max[$k], 'right') . '<b class="' . ($v[1] > $v[0] ? 's285-ahead' : '') . '">' . esc_html(s285_hud_value($k, $v[1])) . '</b></li>';
    }
    return '<div class="s285-pair-pick">' . $pick(0) . $pick(1) . '</div><ul class="s285-pair-rows" data-max="' . esc_attr((string) wp_json_encode($max)) . '" aria-live="polite">' . $rows . '</ul>';
}

function s285_hud_dot(int $i, float $x, float $y): string
{
    return match ($i) {
        0 => '<circle class="s285-pin-0" cx="' . $x . '" cy="' . $y . '" r="6"/>',
        1 => '<rect class="s285-pin-1" x="' . ($x - 5.5) . '" y="' . ($y - 5.5) . '" width="11" height="11"/>',
        default => '<path class="s285-pin-2" d="M' . $x . ' ' . ($y - 7) . 'l7 12h-14z"/>',
    };
}

function s285_hud_scatter(array $sets): string
{
    $all = array_merge(...array_column($sets, 'items'));
    $mx = (int) (ceil(max(array_map('intval', array_column($all, 'mins'))) / 90) * 90);
    $my = max(array_map('intval', array_column($all, 'goals'))) + 1;
    $x = fn ($v) => round(54 + 900 * $v / $mx, 1);
    $y = fn ($v) => round(352 - 320 * $v / $my, 1);
    $svg = '';
    for ($m = 0; $m <= $mx; $m += 90) {
        $svg .= '<line x1="' . $x($m) . '" y1="32" x2="' . $x($m) . '" y2="352"/><text x="' . $x($m) . '" y="374" text-anchor="middle">' . $m . '</text>';
    }
    for ($g = 0; $g < $my; $g += $my > 12 ? 2 : 1) {
        $svg .= '<line x1="54" y1="' . $y($g) . '" x2="954" y2="' . $y($g) . '"/><text x="44" y="' . ($y($g) + 5) . '" text-anchor="end">' . $g . '</text>';
    }
    $dots = '';
    $names = '';
    $used = array();
    foreach ($sets as $i => $set) {
        foreach ($set['items'] as $p) {
            $px = $x((int) $p['mins']);
            $py = $y((int) $p['goals']);
            $dots .= '<g><title>' . esc_html($p['name'] . ', ' . $p['club']['name'] . ': ' . (int) $p['goals'] . ' bàn, ' . (int) $p['mins'] . ' phút') . '</title>' . s285_hud_dot($i, $px, $py) . '</g>';
        }
    }
    foreach (array_slice(s285_hud_people($sets), 0, 8) as $p) {
        $px = $x((int) $p['mins']);
        $py = $y((int) $p['goals']);
        $wide = 8.4 * mb_strlen($p['name']);
        $left = $px + 14 + $wide > 954;
        $from = $left ? $px - 12 - $wide : $px + 12;
        foreach ($used as [$a, $b, $h]) {
            if (abs($h - $py) < 16 && $from < $b && $from + $wide > $a) {
                continue 2;
            }
        }
        $used[] = array($from - 14, $from + $wide, $py);
        $names .= '<text class="s285-pin-name" x="' . ($left ? $px - 12 : $px + 12) . '" y="' . ($py + 5) . '"' . ($left ? ' text-anchor="end"' : '') . '>' . esc_html($p['name']) . '</text>';
    }
    return '<svg class="s285-scatter" viewBox="0 0 970 408" role="img" aria-label="Biểu đồ số phút thi đấu và số bàn của ' . count($all) . ' cầu thủ"><text x="10" y="18">bàn thắng</text><g class="s285-scatter-grid">' . $svg . '</g>' . $dots . $names . '<text x="954" y="400" text-anchor="end">phút thi đấu, mỗi vạch 90 phút</text></svg>';
}

function s285_hud_peaks(array $people): array
{
    $sum = fn (array $p) => (int) $p['goals'] + (int) $p['assists'];
    $out = array();
    foreach (array('Bàn mỗi 90 phút' => array('rate', fn ($p) => $p['rate']), 'Kiến tạo' => array('assists', fn ($p) => (int) $p['assists']), 'Bàn cộng kiến tạo' => array('goals', $sum), 'Người trẻ nhất' => array('age', fn ($p) => (int) $p['age'] ? -(int) $p['age'] : -99)) as $label => [$key, $of]) {
        $set = $people;
        usort($set, fn ($a, $b) => $of($b) <=> $of($a));
        $top = $of($set[0]);
        $same = count(array_filter($set, fn ($p) => $of($p) === $top)) - 1;
        $out[] = array($label, $key === 'age' ? abs($top) . ' tuổi' : s285_hud_value($key, $top), $set[0], $same);
    }
    return $out;
}

function s285_player_card(array $p, int $league, int $rank = 0): string
{
    $goals = (int) $p['goals'];
    $sum = max(1, $goals + (int) $p['assists']);
    return '<article class="s285-person" data-find="' . esc_attr(remove_accents(mb_strtolower($p['name'] . ' ' . $p['club']['name'] . ' ' . $p['nation']))) . '"><div class="s285-person-id">' . s285_hud_face($p, 64) . '<div><h3><a href="' . esc_url(s285_player_url($league, $p)) . '">' . esc_html($p['name']) . '</a></h3><p>' . esc_html($p['club']['name']) . '</p></div>' . ($rank ? '<b class="s285-tier" title="Hạng ' . $rank . '">' . s285_hud_tier($rank) . '</b>' : '') . '</div><p class="s285-person-mix"><span><b>' . $goals . '</b> bàn</span><span><b>' . (int) $p['assists'] . '</b> kiến tạo</span><span><b>' . (int) $p['apps'] . '</b> trận</span></p><svg class="s285-gauge s285-gauge-mix" viewBox="0 0 100 10" preserveAspectRatio="none" aria-hidden="true"><rect class="s285-gauge-bed" width="100" height="10"/><rect class="s285-gauge-on" width="' . round(100 * $goals / $sum, 1) . '" height="10"/></svg></article>';
}

function s285_scorer_table(array $items, int $max = 0): string
{
    $set = $max ? array_slice($items, 0, $max) : $items;
    $top = max(1, (int) ($set[0]['goals'] ?? 1));
    $html = '';
    foreach ($set as $i => $p) {
        $goals = (int) $p['goals'];
        $html .= '<li><i>' . ($i + 1) . '</i><b class="s285-tier">' . s285_hud_tier($i + 1) . '</b>' . s285_hud_face($p, 44) . '<span class="s285-scoreboard-who"><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['club']['name']) . '</small></span><span class="s285-scoreboard-bar">' . s285_hud_bar('goals', $goals, $top) . '<small>' . (int) $p['assists'] . ' kiến tạo, ' . (int) $p['apps'] . ' trận, ' . ($goals ? s285_number((int) $p['mins'] / $goals) . ' phút một bàn' : '') . '</small></span><strong>' . $goals . '<small> bàn</small></strong></li>';
    }
    return '<ol class="s285-points-board">' . $html . '</ol>';
}

function s285_best_table(array $list): string
{
    $html = '';
    foreach ($list['items'] as $i => $p) {
        $facts = array_filter(array((int) $p['goals'] ? (int) $p['goals'] . ' bàn' : '', (int) $p['assists'] ? (int) $p['assists'] . ' kiến tạo' : '', (int) $p['shots'] ? (int) $p['shots_on'] . '/' . (int) $p['shots'] . ' cú sút trúng đích' : '', (int) $p['mins'] . ' phút'));
        $html .= '<li><i>' . ($i + 1) . '</i>' . s285_hud_face($p, 44) . '<span class="s285-scoreboard-who"><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['team']['name'] . ', trận ' . $p['event']['home']['score'] . '-' . $p['event']['away']['score']) . '</small></span><span class="s285-scoreboard-bar">' . s285_hud_bar('rating', (float) $p['rating'], 10) . '<small>' . esc_html(implode(', ', $facts)) . '</small></span><strong>' . esc_html(s285_number($p['rating'], 1)) . '<small> /10</small></strong></li>';
    }
    return $html === '' ? '' : '<ol class="s285-points-board s285-points-board-best">' . $html . '</ol>';
}

function s285_ui_event(array $e): string
{
    $show = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $team = fn (array $t, string $side) => '<span class="s285-node-team s285-node-' . $side . ($t['win'] ? ' s285-node-won' : '') . '">' . s285_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span></span>';
    $mid = $show ? '<b>' . esc_html((string) $e['home']['score']) . '<i>:</i>' . esc_html((string) $e['away']['score']) . '</b>' : '<b>' . s285_time('H:i', $e['ts']) . '</b>';
    return s285_event_open($e, 's285-node') . '<span class="s285-node-when">' . ($show ? s285_time('H:i', $e['ts']) . ' ' : '') . esc_html(s285_time('d/m', $e['ts'])) . '</span>' . $team($e['home'], 'home') . $mid . $team($e['away'], 'away') . '<span class="s285-node-state">' . ($e['state'] === 'ns' ? '' : esc_html($e['label'])) . '</span>' . s285_event_close($e);
}

function s285_ui_post(array $p): string
{
    return '<article class="s285-memo"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3>' . ($p['lead'] !== '' ? '<p>' . esc_html($p['lead']) . '</p>' : '') . '<time datetime="' . esc_attr(s285_time('c', $p['ts'])) . '">' . esc_html(s285_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s285_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s285-folio-head">' . s285_crumbs() . '<div class="s285-frame"><h1 class="s285-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s285-folio-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s285_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t, string $k) => '<div class="s285-versus-' . $k . '">' . s285_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], s285_time('d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s285-versus s285-is-' . $e['state'] . '">' . $side($e['home'], 'home') . '<p><strong>' . esc_html($e['home']['score'] === '' ? s285_time('H:i', $e['ts']) : $e['home']['score'] . ':' . $e['away']['score']) . '</strong><span>' . esc_html($e['state'] === 'ns' ? 'Chưa đá' : $e['label']) . ($e['note'] !== '' ? '<br>' . esc_html($e['note']) : '') . '</span></p>' . $side($e['away'], 'away') . '<p class="s285-versus-meta">' . esc_html(implode(', ', $meta)) . '</p></div>';
}
