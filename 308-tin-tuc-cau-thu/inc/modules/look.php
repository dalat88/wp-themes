<?php
defined('ABSPATH') || exit;

const S149_ROLES = array('G' => 'Thủ môn', 'D' => 'Hậu vệ', 'M' => 'Tiền vệ', 'F' => 'Tiền đạo');

function s149_ui_event(array $e): string
{
    $half = fn (array $t, string $where) => '<span class="s149-kit-half s149-kit-' . $where . ($t['win'] ? ' s149-kit-won' : '') . '">' . s149_logo($t, 30) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    $say = match ($e['state']) {
        'ns' => s149_time('H:i', $e['ts']),
        'ft' => 'Hết giờ',
        default => $e['label'],
    };
    return s149_event_open($e, 's149-kit')
        . $half($e['home'], 'home') . $half($e['away'], 'away')
        . '<span class="s149-kit-tag">' . esc_html($say) . '<small>' . esc_html($e['state'] === 'ft' || $e['state'] === 'live' ? $e['note'] : s149_time('d/m', $e['ts'])) . '</small></span>'
        . s149_event_close($e);
}

function s149_ui_post(array $p): string
{
    return '<article class="s149-patch"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s149_time('c', $p['ts'])) . '"><b>' . esc_html(s149_time('j', $p['ts'])) . '</b><span>tháng ' . esc_html(s149_time('n', $p['ts'])) . '</span></time><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat'] . ', ' . s149_time('d/m/Y', $p['ts'])) . '</p></a></article>';
}

function s149_back_number(): string
{
    if (is_singular('post')) {
        return (string) get_the_date('j');
    }
    foreach (array_values(s149_menu('main')) as $i => $item) {
        if ($item['here'] || array_filter($item['kids'], fn ($kid) => $kid['here'])) {
            return (string) ($i + 1);
        }
    }
    return '';
}

function s149_page_head(string $title, string $lead = '', string $side = ''): string
{
    $num = s149_back_number();
    return '<header class="s149-shirtback">' . ($num !== '' ? '<b aria-hidden="true">' . esc_html($num) . '</b>' : '') . s149_crumbs() . '<h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s149_group_head(array $group): string
{
    $l = $group['league'];
    $name = esc_html($l['name']);
    return '<header class="s149-sleeve">' . s149_league_mark($l) . '<h3>' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . $name . '</a>' : $name) . '</h3><span>' . esc_html($l['country']) . '</span><b>' . count($group['items']) . '</b></header>';
}

function s149_star(int $league): ?array
{
    $season = s149_fb_league($league);
    $done = array_reverse(array_values(array_filter($season['items'], fn ($e) => $e['state'] === 'ft')));
    foreach (array_slice($done, 0, 3) as $e) {
        $match = s149_fb_match($league, (int) $e['id']);
        $players = array_filter(($match['stop'] ?? '') === '' ? $match['players'] ?? array() : array(), fn ($p) => (float) $p['rating'] > 0 && (int) $p['num'] > 0);
        if ($players) {
            usort($players, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
            return array('who' => $players[0], 'event' => $e, 'club' => $e[$players[0]['side']], 'league' => $season['league']);
        }
    }
    return null;
}

function s149_jersey(array $star, int $i): string
{
    $p = $star['who'];
    $e = $star['event'];
    $facts = array('điểm' => number_format((float) $p['rating'], 1, ',', ''), 'phút' => (int) $p['mins']);
    foreach (array('goals' => 'bàn', 'assists' => 'kiến tạo', 'saves' => 'cứu thua', 'shots_on' => 'sút trúng', 'key_passes' => 'chuyền mở', 'duels_won' => 'tranh chấp thắng') as $key => $word) {
        if ((int) $p[$key] > 0 && count($facts) < 4) {
            $facts[$word] = (int) $p[$key];
        }
    }
    $list = '';
    foreach ($facts as $word => $v) {
        $list .= '<li><b>' . esc_html((string) $v) . '</b> ' . esc_html($word) . '</li>';
    }
    $body = '<span class="s149-jersey-name">' . esc_html($p['name']) . '</span>'
        . '<span class="s149-jersey-num">' . (int) $p['num'] . '</span>'
        . '<span class="s149-jersey-who">' . ($p['photo'] !== '' ? '<img src="' . esc_url($p['photo']) . '" alt="" width="64" height="64" loading="lazy" decoding="async">' : '') . '<span>' . esc_html((S149_ROLES[$p['pos']] ?? 'Cầu thủ') . ', ' . $star['club']['name']) . '</span></span>'
        . '<ul>' . $list . '</ul>'
        . '<small>' . esc_html($star['league']['name'] . ': ' . $e['home']['name'] . ' ' . s149_event_score($e, '-') . ' ' . $e['away']['name']) . '</small>';
    $class = 's149-jersey s149-jersey-' . ($i % 5 + 1);
    return $e['url'] !== '' ? '<a class="' . $class . '" href="' . esc_url($e['url']) . '">' . $body . '</a>' : '<div class="' . $class . '">' . $body . '</div>';
}
