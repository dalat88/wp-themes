<?php
defined('ABSPATH') || exit;

function s293_slip_word(array $e): array
{
    $us = (int) S293_SITE['club']['id'];
    $side = $e['home']['id'] === $us ? 'home' : ($e['away']['id'] === $us ? 'away' : '');
    if ($side === '' || $e['state'] !== 'ft' || $e['home']['score'] === '') {
        return array('', '');
    }
    $for = (int) $e[$side]['score'];
    $not = (int) $e[$side === 'home' ? 'away' : 'home']['score'];
    if ($for === $not) {
        $pens = preg_match('/^Luân lưu (\d+)-(\d+)/u', $e['note'], $m) ? ($side === 'home' ? $m[1] - $m[2] : $m[2] - $m[1]) : 0;
        return array('d', $pens ? ($pens > 0 ? 'Thắng luân lưu' : 'Thua luân lưu') : ($for ? 'Chia điểm' : 'Không bàn thắng'));
    }
    return $for > $not ? array('w', $not ? 'Thắng cách ' . ($for - $not) . ' bàn' : 'Thắng, sạch lưới') : array('l', $for ? 'Có bàn gỡ' : 'Chưa ghi bàn');
}

function s293_slip_cup(array $e): string
{
    return array(532 => 'U23 châu Á', 952 => 'Vòng loại U23 châu Á', 908 => 'U23 Đông Nam Á')[(int) $e['league']['id']] ?? (string) $e['league']['name'];
}

function s293_slip_round(array $e): string
{
    return $e['round'] === $e['league']['name'] ? '' : strtr($e['round'], array('3rd place' => 'Tranh hạng ba', '3rd Place Final' => 'Tranh hạng ba'));
}

function s293_ui_event(array $e): string
{
    $e['url'] = $e['ts'] < s293_day_ts('2026-07-06') ? '' : $e['url'];
    [$mark, $word] = s293_slip_word($e);
    $line = fn (array $t) => '<span class="s293-slip-team' . ($t['win'] ? ' s293-slip-won' : '') . '">' . s293_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    return s293_event_open($e, 's293-slip' . ($mark !== '' ? ' s293-slip-' . $mark : '')) . '<span class="s293-slip-top"><span>' . esc_html(s293_slip_cup($e)) . '</span><small>' . esc_html($e['state'] === 'ns' || $e['state'] === 'ft' ? s293_slip_round($e) : $e['label']) . '</small></span>' . $line($e['home']) . $line($e['away'])
        . '<span class="s293-slip-end"><time datetime="' . esc_attr(s293_time('c', $e['ts'])) . '">' . esc_html(s293_weekday(s293_time('Y-m-d', $e['ts']), true) . ' ' . s293_time('d/m/Y, H:i', $e['ts'])) . '</time>' . ($word !== '' ? '<i>' . esc_html($word) . '</i>' : '') . '</span>' . s293_event_close($e);
}

function s293_ui_post(array $p): string
{
    return '<article class="s293-memo"><p>' . esc_html($p['cat']) . '</p><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><time datetime="' . esc_attr(s293_time('c', $p['ts'])) . '">' . s293_time('d/m/Y', $p['ts']) . '</time></article>';
}

function s293_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s293-view-head">' . s293_crumbs() . '<h1 class="s293-view-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s293-view-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s293_reports(array $events): string
{
    $sets = array();
    foreach ($events as $e) {
        $sets[s293_slip_cup($e) . ' ' . s293_time('Y', $e['ts'])][] = $e;
    }
    $rows = array();
    foreach ($sets as $name => $items) {
        $n = s293_club_sums($items);
        $last = $items[0];
        $them = $last[$last['side'] === 'home' ? 'away' : 'home'];
        $rows[] = array(esc_html((string) $name), (string) $n['pl'], '<b>' . $n['W'] . '</b>-' . $n['D'] . '-' . $n['L'], $n['gf'] . ':' . $n['ga'], esc_html((s293_slip_round($last) !== '' ? s293_slip_round($last) . ': ' : '') . $last[$last['side']]['score'] . '-' . $them['score'] . ' trước ' . $them['name'] . (str_starts_with($last['note'], 'Luân lưu') ? ', ' . mb_strtolower($last['note']) : '')));
    }
    return s293_table(array('Giải', 'Trận', 'T-H-B', 'Bàn', 'Trận cuối cùng'), $rows, 's293-reports');
}

function s293_own_groups(array $season): array
{
    $of = array();
    $rows = array();
    foreach (s293_event_pick($season['items'], 'ft') as $e) {
        if (!preg_match('/^Vòng bảng|^Bảng/u', $e['round'])) {
            continue;
        }
        [$a, $b] = array($e['home']['id'], $e['away']['id']);
        $from = $of[$b] ?? $b;
        $to = $of[$a] ?? $a;
        $of[$a] = $to;
        $of[$b] = $to;
        $of = array_map(fn ($g) => $g === $from ? $to : $g, $of);
        foreach (array(array('home', 'away'), array('away', 'home')) as [$us, $them]) {
            $r = $rows[$e[$us]['id']] ?? array('team' => $e[$us], 'pl' => 0, 'w' => 0, 'd' => 0, 'l' => 0, 'gf' => 0, 'ga' => 0);
            $for = (int) $e[$us]['score'];
            $not = (int) $e[$them]['score'];
            $r['pl']++;
            $r[$for > $not ? 'w' : ($for === $not ? 'd' : 'l')]++;
            $r['gf'] += $for;
            $r['ga'] += $not;
            $rows[$e[$us]['id']] = $r;
        }
    }
    $groups = array();
    foreach ($rows as $id => $r) {
        $groups[$of[$id]][$id] = $r + array('pts' => 3 * $r['w'] + $r['d'], 'gd' => $r['gf'] - $r['ga']);
    }
    foreach ($groups as &$g) {
        uasort($g, fn ($a, $b) => array($b['pts'], $b['gd'], $b['gf']) <=> array($a['pts'], $a['gd'], $a['gf']));
    }
    return $groups;
}

function s293_view_club_table(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    $first = null;
    foreach (s293_club_leagues() as [$id, $year]) {
        $season = s293_fb_league($id, $year);
        $first = $first ?? $season;
        foreach (s293_own_groups($season) as $group) {
            if (!isset($group[(int) S293_SITE['club']['id']])) {
                continue;
            }
            $rows = array();
            foreach (array_values($group) as $i => $r) {
                $rows[] = array(($i + 1) . '. ' . s293_who($r['team']), (string) $r['pl'], $r['w'] . '-' . $r['d'] . '-' . $r['l'], $r['gf'] . ':' . $r['ga'], '<b>' . $r['pts'] . '</b>');
            }
            $last = $season['items'][array_key_last($season['items'])];
            $html .= s293_section(s293_slip_cup($last) . ' ' . s293_time('Y', $last['ts']), s293_table(array('Đội', 'Trận', 'T-H-B', 'Bàn', 'Điểm'), $rows, 's293-marked'));
        }
    }
    return array('html' => $html !== '' ? s293_stamp($first) . '<div class="s293-marksheets">' . $html . '</div><p class="s293-notehint">Nguồn không gửi bảng điểm của các giải này, nên trang tự cộng từ kết quả vòng bảng. Thứ tự xếp theo điểm, hiệu số rồi số bàn thắng, chưa xét đối đầu.</p>' : s293_none($first, 'Nguồn chưa có kết quả vòng bảng nào của đội.'), 'index' => $html !== '', 'ttl' => 900);
}

function s293_view_club_squad(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $sheet = s293_club_sheet();
    if ($sheet) {
        $m = $sheet['match'];
        $m['lineups'] = array($sheet['side'] => $m['lineups'][$sheet['side']]);
        $m['players'] = array_values(array_filter($m['players'], fn ($p) => $p['side'] === $sheet['side']));
        return array('html' => '<p class="s293-notehint">Danh sách lấy từ trận gần nhất có đội hình.</p>' . s293_ui_event($sheet['event']) . s293_section('Đội hình ra sân', s293_match_lineups($m)) . s293_section('Điểm từng cầu thủ', s293_match_players($m, 20)), 'ttl' => 900);
    }
    $html = '';
    foreach (s293_club_leagues() as [$id, $year]) {
        $top = s293_fb_scorers($id);
        $rows = array();
        foreach ($top['items'] as $p) {
            if ($p['club']['id'] === (int) S293_SITE['club']['id']) {
                $rows[] = array(esc_html($p['name']), (string) $p['apps'], '<b>' . (int) $p['goals'] . '</b>');
            }
        }
        $html .= $rows ? s293_section(s293_slip_cup(array('league' => array('id' => $id) + (array) $top['league'])) . ' ' . $top['season'], s293_table(array('Cầu thủ', 'Trận', 'Bàn'), $rows, 's293-marked')) : '';
    }
    return array('html' => s293_gap('Chưa có danh sách ra sân', 'Nguồn chưa gửi đội hình các trận gần đây. Danh sách sẽ hiện sau trận tới.') . ($html !== '' ? '<h2 class="s293-section-title">Các tuyển thủ đã ghi bàn</h2><div class="s293-marksheets">' . $html . '</div>' : ''), 'index' => $html !== '', 'ttl' => 600);
}
