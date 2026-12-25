<?php
defined('ABSPATH') || exit;

const S268_TITLE_FLAGS = array('Brazil' => 'br', 'Đức' => 'de', 'Ý' => 'it', 'Argentina' => 'ar', 'Pháp' => 'fr', 'Uruguay' => 'uy', 'Tây Ban Nha' => 'es', 'Anh' => 'gb-eng', 'Bồ Đào Nha' => 'pt', 'Hà Lan' => 'nl', 'Croatia' => 'hr', 'Bỉ' => 'be', 'Ma Rốc' => 'ma', 'Na Uy' => 'no');

function s268_ui_event(array $e): string
{
    $score = s268_event_score($e, '-');
    $side = fn (array $t) => '<span' . ($t['win'] ? ' class="s268-pass-won"' : '') . '>' . s268_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span></span>';
    $end = $score !== '-' ? '<b>' . (int) $e['home']['score'] . '</b><b>' . (int) $e['away']['score'] . '</b>' : '<i>' . esc_html($e['state'] === 'ns' ? s268_time('H:i', $e['ts']) : $e['label']) . '</i>';
    return s268_event_open($e, 's268-pass s268-is-' . $e['state']) . '<time datetime="' . esc_attr(s268_time('c', $e['ts'])) . '"><b>' . s268_time('d', $e['ts']) . '</b>thg ' . s268_time('n', $e['ts']) . '</time><span class="s268-pass-teams">' . $side($e['home']) . $side($e['away']) . ($e['state'] === 'live' || $e['note'] !== '' ? '<small>' . esc_html($e['state'] === 'live' ? $e['label'] : $e['note']) . '</small>' : '') . '</span><span class="s268-pass-end">' . $end . '</span>' . s268_event_close($e);
}

function s268_ui_post(array $p): string
{
    return '<article class="s268-leaflet"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s268_time('c', $p['ts'])) . '">Dán ngày ' . esc_html(s268_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s268_motif(int $kind): string
{
    $html = '';
    if ($kind === 0) {
        foreach (array(150, 122, 94, 66, 38) as $i => $r) {
            $html .= '<ellipse class="s268-motif-' . ($i % 2 ? 'a' : 'b') . '" cx="100" cy="150" rx="' . $r . '" ry="' . round($r * .78) . '"/>';
        }
    } elseif ($kind === 1) {
        for ($i = 0; $i < 12; $i += 2) {
            $a = deg2rad(180 + $i * 16.4);
            $b = deg2rad(180 + ($i + 1) * 16.4);
            $html .= '<path class="s268-motif-b" d="M100 150L' . round(100 + 260 * cos($a)) . ' ' . round(150 + 260 * sin($a)) . 'L' . round(100 + 260 * cos($b)) . ' ' . round(150 + 260 * sin($b)) . 'z"/>';
        }
        $html .= '<circle class="s268-motif-a" cx="100" cy="150" r="46"/>';
    } elseif ($kind === 2) {
        $html = '<circle class="s268-motif-a" cx="128" cy="66" r="78"/><path class="s268-motif-b" d="M128 38l27 20-10 32h-34l-10-32zM128 38V-12M155 58l46-16M145 90l29 42M111 90l-29 42M101 58L54 42"/><path class="s268-motif-line" d="M128 38V-12M155 58l48-16M145 90l29 42M111 90l-29 42M101 58L52 42"/>';
    } elseif ($kind === 3) {
        foreach (array(-60, 0, 60, 120, 180) as $x) {
            $html .= '<path class="s268-motif-b" d="M' . $x . ' 150L' . ($x + 80) . ' 0h30L' . ($x + 30) . ' 150z"/>';
        }
        $html .= '<circle class="s268-motif-a" cx="100" cy="72" r="34"/>';
    } elseif ($kind === 4) {
        $html = '<path class="s268-motif-b" d="M0 0h200v75H0z"/><path class="s268-motif-line" d="M-5 75H205M100 34a41 41 0 1 1 0 82 41 41 0 1 1 0-82M50-4v28h100V-4M50 154v-28h100v28"/><circle class="s268-motif-a" cx="100" cy="75" r="9"/>';
    } else {
        for ($i = -150; $i < 200; $i += 25) {
            $html .= '<path class="s268-motif-line" d="M' . $i . ' 0l150 150M' . ($i + 150) . ' 0L' . $i . ' 150"/>';
        }
        $html .= '<circle class="s268-motif-a" cx="136" cy="54" r="26"/>';
    }
    return '<svg class="s268-motif" viewBox="0 0 200 150" preserveAspectRatio="xMidYMid slice" aria-hidden="true">' . $html . '</svg>';
}

function s268_poster(int $year, string $first, string $second, int $i): string
{
    return '<li class="s268-artwork s268-ink-' . ($i % 4) . '">' . s268_motif($i % 6) . '<span><b>' . $year . '</b><strong>' . esc_html($first) . '</strong><small>Á quân ' . esc_html($second) . '</small></span></li>';
}

function s268_titles(array $rows, string $now): array
{
    $count = array();
    foreach (array_merge($now !== '' ? array($now) : array(), array_column($rows, 0)) as $team) {
        $team = $team === 'Tây Đức' ? 'Đức' : $team;
        $count[$team] = ($count[$team] ?? 0) + 1;
    }
    arsort($count);
    return $count;
}

function s268_tree(array $events): array
{
    $by = array();
    foreach ($events as $e) {
        foreach (array('home', 'away') as $side) {
            $by[$e['round']][$e[$side]['id']] = $e;
        }
    }
    $final = array_values($by['Chung kết'] ?? array())[0] ?? array();
    if (!$final) {
        return array();
    }
    $out = array('final' => $final, 'left' => array(), 'right' => array());
    foreach (array('left' => 'home', 'right' => 'away') as $wing => $side) {
        $teams = array($final[$side]['id']);
        foreach (array('Bán kết', 'Tứ kết', 'Vòng 1/8') as $round) {
            $next = $set = array();
            foreach ($teams as $id) {
                $e = $by[$round][$id] ?? null;
                if (!$e) {
                    return array();
                }
                $set[] = $e;
                $next[] = $e['home']['id'];
                $next[] = $e['away']['id'];
            }
            $out[$wing][$round] = $set;
            $teams = $next;
        }
    }
    return $out;
}

function s268_knot(array $e): string
{
    $side = fn (array $t) => '<span' . ($t['win'] ? ' class="s268-knot-won"' : '') . '>' . s268_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    return '<li>' . s268_event_open($e, 's268-knot') . $side($e['home']) . $side($e['away']) . (str_starts_with($e['note'], 'Luân') ? '<small>' . esc_html($e['note']) . '</small>' : '') . s268_event_close($e) . '</li>';
}

function s268_page_head(string $title, string $lead = '', string $side = ''): string
{
    $kind = strlen($title) % 6;
    return '<header class="s268-document-head s268-banner s268-ink-' . ($kind % 4) . '">' . s268_motif($kind) . '<div>' . s268_crumbs() . '<h1 class="s268-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s268-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s268_by_day(array $events): string
{
    $html = '';
    foreach (s268_event_days($events) as $day => $items) {
        $html .= '<section class="s268-pool" data-group><header class="s268-pool-head"><h3 class="s268-pool-name">' . esc_html(s268_day_label($day)) . '</h3><span class="s268-pool-count">' . count($items) . ' trận</span></header><div class="s268-pool-list">' . implode('', array_map('s268_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s268_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $gd = (int) $r['gd'];
        $rows .= '<tr class="' . esc_attr($r['zone'][0]) . '"><td class="s268-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s268_who($r['team'], 24) . '</th><td>' . (int) $r['pl'] . '</td><td>' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td><td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s268-rank-points">' . (int) $r['pts'] . '</td></tr>';
    }
    $letter = preg_match('/^Bảng (\S+)$/u', $group['name'], $m) ? $m[1] : '';
    return '<div class="s268-slider s268-sheetlet"><table class="s268-rank"><caption>' . ($letter !== '' ? 'Bảng <b>' . esc_html($letter) . '</b>' : esc_html($group['name'])) . '</caption><thead><tr><th scope="col"><span class="s268-sr">Hạng</span></th><th scope="col">Đội</th><th scope="col">Trận</th><th scope="col">Bàn</th><th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s268_match_head(array $m): string
{
    $e = $m['event'];
    $half = fn (array $t, string $ink, int $kind) => '<div class="s268-bill-half ' . $ink . '">' . s268_motif($kind) . '<div>' . s268_logo($t, 110) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div></div>';
    $words = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s268-bill s268-is-' . esc_attr($e['state']) . '"><div class="s268-bill-duo">' . $half($e['home'], 's268-ink-0', 1) . $half($e['away'], 's268-ink-1', 0) . '<div class="s268-bill-core"><strong>' . esc_html($e['state'] === 'ns' ? s268_time('H:i', $e['ts']) : s268_event_score($e, '-')) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s268_time('d/m/Y', $e['ts']) : $e['label']) . '</span></div></div><p>' . esc_html(implode(', ', $words) . '. ' . s268_time('H:i d/m/Y', $e['ts']) . ' giờ Việt Nam.') . '</p></div>';
}
