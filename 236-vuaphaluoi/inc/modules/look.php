<?php
defined('ABSPATH') || exit;

function s283_race_all(): array
{
    $ids = array_slice(array_map('intval', array_diff(S283_SITE['top_leagues'], array(2, 3, 340))), 0, 5);
    $info = s283_fb_leagues()['items'];
    $big = array_filter($ids, fn ($id) => !empty($info[$id]['season']));
    S283_Feed::many(array_merge(array_map(fn ($id) => "football/leagues/$id/{$info[$id]['season']}.json", $big), array_map(fn ($id) => "football/standings/$id.json", $ids)));
    $out = array();
    foreach ($ids as $id) {
        $list = s283_fb_scorers($id);
        if ($list['items']) {
            $name = $list['league']['name'];
            $out[] = array('id' => $id, 'name' => $name, 'year' => s283_fb_season_name($id, $list['season']), 'url' => s283_url('scorers', array($id, $name)), 'items' => array_map(fn ($p) => array('lid' => $id) + $p, $list['items']), 'late' => $list['late'], 'apps' => $list['apps']);
        }
    }
    return $out;
}

function s283_race_say(array $r): string
{
    [$a, $b] = array($r['items'][0], $r['items'][1] ?? null);
    $gap = $b ? (int) $a['goals'] - (int) $b['goals'] : 0;
    $same = count(array_filter($r['items'], fn ($p) => (int) $p['goals'] === (int) $a['goals']));
    $say = $same > 1 ? $same . ' người cùng có ' . (int) $a['goals'] . ' bàn, xếp trên dưới theo kiến tạo rồi số phút.' : $a['name'] . ' hơn người thứ hai ' . $gap . ' bàn.';
    return $say . ($r['late'] ? ' Nguồn mới đếm tới trận thứ ' . $r['apps'] . ', trong khi các đội đã đá ' . $r['late'] . ' trận, nên số thật có thể cao hơn.' : '');
}

function s283_race_link(array $p): string
{
    $url = empty($p['lid']) ? '' : s283_player_url((int) $p['lid'], $p);
    return $url !== '' ? '<a href="' . esc_url($url) . '">' . esc_html($p['name']) . '</a>' : '<b>' . esc_html($p['name']) . '</b>';
}

function s283_race_track(array $items, int $league): string
{
    $max = max(1, (int) ($items[0]['goals'] ?? 1));
    $rows = '';
    foreach ($items as $i => $p) {
        $n = (int) $p['goals'];
        $face = $p['photo'] !== '' ? '<img class="s283-face" src="' . esc_url($p['photo']) . '" alt="" width="52" height="52"' . ($i > 9 ? ' loading="lazy"' : '') . ' decoding="async">' : '<span class="s283-face s283-face-none">' . s283_icon('user', 24) . '</span>';
        $rows .= '<li class="s283-lane' . ($n === $max ? ' s283-lane-top' : '') . '"><i class="s283-lane-no">' . ($i + 1) . '</i><p class="s283-lane-who">' . s283_race_link(array('lid' => $league) + $p) . '<small>' . esc_html($p['club']['name']) . '</small></p><span class="s283-lane-run" aria-hidden="true">' . str_repeat('<i class="s283-lane-goal"></i>', $n) . $face . str_repeat('<i></i>', $max - $n) . '</span><b class="s283-lane-sum">' . $n . '<small> bàn</small></b><small class="s283-lane-more">' . (int) $p['apps'] . ' trận, ' . (int) $p['assists'] . ' kiến tạo</small></li>';
    }
    return '<ol class="s283-lanes">' . $rows . '</ol>';
}

function s283_scorer_table(array $items, int $max = 0): string
{
    $league = (int) get_query_var('s283_tail') ?: (int) S283_SITE['top_leagues'][0];
    $items = $max ? array_slice($items, 0, $max) : $items;
    $rows = array();
    foreach ($items as $i => $p) {
        $rows[] = array('<span class="s283-athlete"><i>' . ($i + 1) . '</i><span>' . s283_race_link(array('lid' => $league) + $p) . '<small>' . esc_html($p['club']['name']) . '</small></span></span>', '<b>' . (int) $p['goals'] . '</b>', (string) (int) $p['assists'], (string) (int) $p['apps'], s283_number((int) $p['mins']), s283_number((int) $p['mins'] / max(1, (int) $p['goals'])));
    }
    return s283_race_track($items, $league) . s283_section('Bảng số', s283_table(array('Cầu thủ', 'Bàn', 'Kiến tạo', 'Trận', 'Phút', 'Phút/bàn'), $rows));
}

function s283_race_quick(array $races, int $max): array
{
    $all = array();
    foreach ($races as $r) {
        foreach ($r['items'] as $p) {
            if ((int) $p['goals'] >= 3 && (int) $p['mins'] > 0) {
                $all[] = $p + array('pace' => (int) $p['mins'] / (int) $p['goals']);
            }
        }
    }
    usort($all, fn ($a, $b) => $a['pace'] <=> $b['pace']);
    return array_slice($all, 0, $max);
}

function s283_race_sums(array $races, int $max): array
{
    $all = array();
    foreach ($races as $r) {
        foreach ($r['items'] as $p) {
            $all[] = $p + array('sum' => (int) $p['goals'] + (int) $p['assists']);
        }
    }
    usort($all, fn ($a, $b) => array($b['sum'], (int) $b['goals']) <=> array($a['sum'], (int) $a['goals']));
    return array_slice($all, 0, $max);
}

function s283_race_soon(array $race, int $max): array
{
    $next = array();
    foreach (s283_event_pick(s283_fb_league($race['id'])['items'], 'ns') as $e) {
        $next[$e['home']['id']] ??= $e;
        $next[$e['away']['id']] ??= $e;
    }
    $out = array();
    foreach (array_slice($race['items'], 0, $max) as $p) {
        if (isset($next[$p['club']['id']])) {
            $out[] = array('player' => $p, 'event' => $next[$p['club']['id']]);
        }
    }
    return $out;
}

function s283_player_card(array $p, int $league, int $rank = 0): string
{
    $face = $p['photo'] !== '' ? '<img class="s283-face" src="' . esc_url($p['photo']) . '" alt="" width="72" height="72" loading="lazy" decoding="async">' : '<span class="s283-face s283-face-none" aria-hidden="true">' . s283_icon('user', 32) . '</span>';
    return '<article class="s283-person s283-bib" data-find="' . esc_attr(remove_accents(mb_strtolower($p['name'] . ' ' . $p['club']['name'] . ' ' . $p['nation']))) . '"><p class="s283-bib-no"><b>' . (int) $p['goals'] . '</b> bàn</p>' . $face . '<h3>' . s283_race_link(array('lid' => $league) + $p) . '</h3><p>' . esc_html($p['club']['name']) . '</p><p class="s283-bib-line">' . ($rank ? 'Hạng ' . $rank . ', ' : '') . (int) $p['apps'] . ' trận, ' . (int) $p['assists'] . ' kiến tạo</p></article>';
}

function s283_ui_event(array $e): string
{
    $lane = fn (array $t) => '<span class="s283-dash-team' . ($t['win'] ? ' s283-dash-won' : '') . '">' . s283_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    $small = $e['state'] === 'ns' || $e['state'] === 'ft' ? s283_weekday(s283_time('Y-m-d', $e['ts']), true) . ' ' . s283_time('d/m', $e['ts']) : $e['label'];
    return s283_event_open($e, 's283-dash') . '<span class="s283-dash-gun"><b>' . s283_time('H:i', $e['ts']) . '</b><small>' . esc_html($small) . '</small></span><span class="s283-dash-lanes">' . $lane($e['home']) . $lane($e['away']) . '</span>' . s283_event_close($e);
}

function s283_ui_post(array $p): string
{
    return '<article class="s283-leaflet"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><time datetime="' . esc_attr(s283_time('c', $p['ts'])) . '">' . esc_html(s283_time('d/m/Y', $p['ts'])) . '</time>' . ($p['lead'] !== '' ? '<p>' . esc_html($p['lead']) . '</p>' : '') . '</article>';
}

function s283_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s283-folio-head"><div class="s283-folio-line"><h1 class="s283-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s283-folio-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . s283_crumbs() . $side . '</header>';
}

function s283_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $lead = (int) ($group['rows'][0]['pts'] ?? 0);
    $rows = '';
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $gd = (int) $r['gd'];
        $gap = $lead - (int) $r['pts'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s283-zone-' . $r['zone'][0] . '"' : '') . '><td class="s283-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s283_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s283-fullrow">' . (int) $r['w'] . '-' . (int) $r['d'] . '-' . (int) $r['l'] . '</td><td class="s283-fullrow">' . (int) $r['gf'] . '</td><td class="s283-fullrow">' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s283-rank-points">' . (int) $r['pts'] . '</td><td class="s283-rank-gap">' . ($gap ? '−' . $gap : 'dẫn đầu') . '</td></tr>';
    }
    return '<div class="s283-slider"><table class="s283-rank">' . (preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col">Làn</th><th scope="col">Đội</th><th scope="col">Trận</th>'
        . ($wide ? '<th scope="col" class="s283-fullrow">T-H-B</th><th scope="col" class="s283-fullrow">Ghi</th><th scope="col" class="s283-fullrow">Thủng</th>' : '') . '<th scope="col">HS</th><th scope="col">Điểm</th><th scope="col">Kém</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s283_match_head(array $m): string
{
    $e = $m['event'];
    $row = fn (array $t) => '<p class="s283-listing-lane' . ($t['win'] ? ' s283-listing-won' : '') . '">' . s283_logo($t, 52) . '<span>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</span><b>' . esc_html($t['score'] === '' ? '–' : (string) $t['score']) . '</b></p>';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s283-snapshot s283-is-' . $e['state'] . '"><p class="s283-snapshot-top"><b>' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '</b><span>' . esc_html($e['state'] === 'ns' ? s283_day_label(s283_time('Y-m-d', $e['ts'])) . ' lúc ' . s283_time('H:i', $e['ts']) : $e['label'] . ', ' . s283_time('H:i d/m/Y', $e['ts'])) . '</span></p>' . $row($e['home']) . $row($e['away']) . '<p class="s283-snapshot-meta">' . esc_html(implode(', ', $meta)) . '</p></div>';
}

// Prioritize the local typefaces used in the first viewport on this homepage.
add_action('wp_head', static function () {
    if (!is_front_page()) {
        return;
    }
    $fonts = array(
        'saira-latin.woff2',
        'oswald-latin.woff2',
        'saira-vietnamese.woff2',
        'oswald-vietnamese.woff2',
    );
    foreach ($fonts as $font) {
        $url = get_stylesheet_directory_uri() . '/assets/fonts/' . $font;
        echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url($url) . '">' . "\n";
    }
}, 0);
