<?php
defined('ABSPATH') || exit;

const S284_LANDS = array('England' => 'Anh', 'Spain' => 'Tây Ban Nha', 'France' => 'Pháp', 'Germany' => 'Đức', 'Italy' => 'Ý', 'Brazil' => 'Brazil', 'Portugal' => 'Bồ Đào Nha', 'Netherlands' => 'Hà Lan', 'Belgium' => 'Bỉ', 'Norway' => 'Na Uy', 'Sweden' => 'Thụy Điển', 'Denmark' => 'Đan Mạch', 'Switzerland' => 'Thụy Sĩ', 'Austria' => 'Áo', 'Poland' => 'Ba Lan', 'Czechia' => 'Séc', 'Turkey' => 'Thổ Nhĩ Kỳ', 'Türkiye' => 'Thổ Nhĩ Kỳ', 'Egypt' => 'Ai Cập', 'Morocco' => 'Maroc', 'Korea Republic' => 'Hàn Quốc', 'South Korea' => 'Hàn Quốc', 'Japan' => 'Nhật Bản', 'USA' => 'Mỹ', 'Vietnam' => 'Việt Nam', 'Hungary' => 'Hungary', 'Scotland' => 'Scotland', 'Wales' => 'Xứ Wales', 'Ireland' => 'Ireland', 'Republic of Ireland' => 'Ireland', 'Greece' => 'Hy Lạp', 'Russia' => 'Nga', 'Australia' => 'Úc', 'Ivory Coast' => 'Bờ Biển Ngà', "Côte d'Ivoire" => 'Bờ Biển Ngà', 'North Macedonia' => 'Bắc Macedonia', 'Congo DR' => 'CHDC Congo');

function s284_album_land(string $land): string
{
    return S284_LANDS[$land] ?? $land;
}

function s284_album_ready(int $matches): void
{
    $info = s284_fb_leagues()['items'];
    $paths = array(s284_fb_path('fixtures', s284_day(-1)));
    foreach (s284_album_ids() as $id) {
        if (!empty($info[$id]['season'])) {
            $paths[] = "football/leagues/$id/{$info[$id]['season']}.json";
        }
        $paths[] = "football/standings/$id.json";
    }
    $top = array_flip(S284_SITE['top_leagues']);
    $items = s284_event_pick(s284_fb_day(s284_day())['items'], 'ft');
    usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot']));
    S284_Feed::many(array_merge($paths, array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', array_slice($items, 0, $matches))));
}

function s284_album_ids(): array
{
    return array_slice(array_values(array_diff(array_map('intval', S284_SITE['top_leagues']), array(2, 3, 340))), 0, 3);
}

function s284_album_sets(): array
{
    $out = array();
    foreach (s284_album_ids() as $id) {
        $list = s284_fb_scorers($id);
        if ($list['items']) {
            $out[] = array('name' => $list['league']['name'], 'url' => s284_url('players', array($id, $list['league']['name'])), 'items' => array_map(fn ($p) => array('lid' => $id) + $p, $list['items']));
        }
    }
    return $out;
}

function s284_album_people(array $sets): array
{
    $all = $sets ? array_merge(...array_column($sets, 'items')) : array();
    usort($all, fn ($a, $b) => array((int) $b['goals'], (int) $b['assists']) <=> array((int) $a['goals'], (int) $a['assists']));
    return $all;
}

function s284_album_ages(array $people): array
{
    $out = array();
    foreach ($people as $p) {
        if ((int) $p['age'] > 14) {
            $out[(int) $p['age']][] = $p;
        }
    }
    ksort($out);
    return $out;
}

function s284_album_peak(array $ages): string
{
    $n = array_map('count', $ages);
    return implode(', ', array_map(fn ($a) => $a . ' tuổi', array_keys($n, max($n), true))) . ', mỗi lứa ' . max($n) . ' người';
}

function s284_album_lands(array $people, int $max): array
{
    $n = array_count_values(array_filter(array_map('strval', array_column($people, 'nation'))));
    arsort($n);
    return array_slice(array_filter($n, fn ($k) => $k > 1), 0, $max, true);
}

function s284_album_name(array $p): string
{
    $url = empty($p['lid']) ? '' : s284_player_url((int) $p['lid'], $p);
    return $url !== '' ? '<a href="' . esc_url($url) . '">' . esc_html($p['name']) . '</a>' : '<b>' . esc_html($p['name']) . '</b>';
}

function s284_album_print(array $p, int $size): string
{
    return '<span class="s284-print s284-print-' . $size . '">' . ($p['photo'] !== '' ? '<img src="' . esc_url($p['photo']) . '" alt="' . esc_attr('Ảnh ' . $p['name']) . '" width="' . $size . '" height="' . $size . '" decoding="async">' : '<span aria-hidden="true">' . s284_icon('user', (int) ($size / 2)) . '</span>') . '</span>';
}

function s284_album_face(array $p): string
{
    $name = $p['name'] . ', ' . $p['club']['name'];
    return $p['photo'] !== '' ? '<img src="' . esc_url($p['photo']) . '" alt="' . esc_attr($name) . '" title="' . esc_attr($name) . '" width="44" height="44" loading="lazy" decoding="async">' : '<i title="' . esc_attr($name) . '">' . s284_icon('user', 22) . '</i>';
}

function s284_player_card(array $p, int $league, int $rank = 0): string
{
    return '<article class="s284-person" data-find="' . esc_attr(remove_accents(mb_strtolower($p['name'] . ' ' . $p['club']['name'] . ' ' . $p['nation']))) . '">' . s284_album_print($p, 120) . '<h3>' . s284_album_name(array('lid' => $league) + $p) . '</h3><p>' . esc_html(implode(', ', array_filter(array($p['club']['name'], s284_album_land((string) $p['nation']), (int) $p['age'] ? (int) $p['age'] . ' tuổi' : '')))) . '</p><p class="s284-person-sum">' . (int) $p['goals'] . ' bàn, ' . (int) $p['assists'] . ' kiến tạo, ' . (int) $p['apps'] . ' trận</p></article>';
}

function s284_ui_event(array $e): string
{
    $goal = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $team = fn (array $t) => '<span class="s284-tear-team' . ($t['win'] ? ' s284-tear-won' : '') . '">' . s284_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span>' . ($goal ? '<b>' . esc_html((string) $t['score']) . '</b>' : '') . '</span>';
    return s284_event_open($e, 's284-tear') . '<span class="s284-tear-main">' . $team($e['home']) . $team($e['away']) . '</span><span class="s284-tear-tear"><b>' . s284_time('H:i', $e['ts']) . '</b><small>' . esc_html(s284_time('d/m', $e['ts'])) . '</small>' . ($e['state'] === 'ns' || $e['state'] === 'ft' ? '' : '<em>' . esc_html($e['label']) . '</em>') . '</span>' . s284_event_close($e);
}

function s284_ui_post(array $p): string
{
    return '<article class="s284-clipping"><time datetime="' . esc_attr(s284_time('c', $p['ts'])) . '">' . esc_html(s284_time('d/m/Y', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3>' . ($p['lead'] !== '' ? '<p>' . esc_html($p['lead']) . '</p>' : '') . '</article>';
}

function s284_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s284-canvas-head">' . s284_crumbs() . '<div class="s284-plate"><h1 class="s284-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s284-canvas-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s284_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s284-faceoff-team"><span class="s284-print">' . s284_logo($t, 88) . '</span><h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s284-faceoff s284-is-' . $e['state'] . '">' . $side($e['home']) . '<div class="s284-faceoff-mid"><p>' . esc_html($e['league']['name']) . '</p><strong>' . esc_html($e['home']['score'] === '' ? s284_time('H:i', $e['ts']) : $e['home']['score'] . '-' . $e['away']['score']) . '</strong><p>' . esc_html(($e['state'] === 'ns' ? '' : $e['label'] . ', ') . s284_time('d/m/Y', $e['ts'])) . ($e['note'] !== '' ? '<br>' . esc_html($e['note']) : '') . '</p></div>' . $side($e['away']) . '<p class="s284-faceoff-meta">' . esc_html(implode(', ', $meta)) . '</p></div>';
}

function s284_match_lineups(array $m): string
{
    $photos = array();
    foreach ($m['players'] as $p) {
        if ($p['photo'] !== '') {
            $photos[$p['side']][(string) $p['name']] = $p;
        }
    }
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set || !$set['xi']) {
            continue;
        }
        $card = function (array $r) use ($photos, $side): string {
            $p = $photos[$side][(string) $r['name']] ?? null;
            return '<li>' . s284_album_print(array('photo' => $p['photo'] ?? '', 'name' => (string) $r['name']), 72) . '<p><b>' . esc_html((string) $r['num']) . '</b> ' . esc_html((string) $r['name']) . '</p></li>';
        };
        $html .= '<div class="s284-squad"><h3>' . esc_html($m['event'][$side]['name']) . ($set['shape'] !== '' ? ' <small>sơ đồ ' . esc_html($set['shape']) . '</small>' : '') . '</h3><ul class="s284-teamsheet">' . implode('', array_map($card, $set['xi'])) . '</ul>' . ($set['subs'] ? '<p class="s284-squad-coach">Dự bị: ' . esc_html(implode(', ', array_map(fn ($r) => (string) $r['name'], $set['subs']))) . '</p>' : '') . ($set['coach'] !== '' ? '<p class="s284-squad-coach">Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . '</div>';
    }
    return $html === '' ? '' : '<div class="s284-squads">' . $html . '</div>';
}
