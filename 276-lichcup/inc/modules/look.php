<?php
defined('ABSPATH') || exit;

const S215_SEEDS = array('left' => array(array(1, 16, 17), array(8, 9, 24), array(5, 12, 21), array(4, 13, 20)), 'right' => array(array(2, 15, 18), array(7, 10, 23), array(6, 11, 22), array(3, 14, 19)));

function s215_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s215-tie-side' . ($t['win'] ? ' s215-tie-won' : '') . '">' . s215_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    return s215_event_open($e, 's215-tie') . '<span class="s215-tie-box">' . $side($e['home']) . $side($e['away']) . '</span><span class="s215-tie-time"><b>' . s215_time('H:i', $e['ts']) . '</b><small>' . esc_html($e['state'] === 'ns' && $e['label'] !== 'Chưa xếp giờ' ? s215_time('d/m', $e['ts']) : $e['label']) . '</small></span>' . s215_event_close($e);
}

function s215_ui_post(array $p): string
{
    return '<article class="s215-sheet"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . '</p><time datetime="' . esc_attr(s215_time('c', $p['ts'])) . '">' . s215_time('d/m/Y', $p['ts']) . '</time></article>';
}

function s215_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s215-leaf-head"><div class="s215-leaf-arm">' . s215_crumbs() . '</div><h1 class="s215-leaf-title">' . esc_html($title) . '</h1><div class="s215-leaf-arm">' . ($lead !== '' ? '<p class="s215-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s215_cup_icon(): string
{
    return '<svg class="s215-cup-big" viewBox="0 0 120 150" aria-hidden="true"><path d="M32 10h56v44a28 28 0 0 1-56 0z"/><path d="M32 20H12c0 26 8 38 25 42M88 20h20c0 26-8 38-25 42" fill="none" stroke-width="7"/><path d="M54 80h12v30H54zM38 110h44v12H38zM28 126h64v14H28z"/></svg>';
}

function s215_cup_ties(array $events): array
{
    $ties = array();
    foreach ($events as $e) {
        $ids = array($e['home']['id'], $e['away']['id']);
        sort($ids);
        $key = implode('-', $ids);
        $ties[$key] ??= array('teams' => array($e['home']['id'] => $e['home'], $e['away']['id'] => $e['away']), 'sum' => array(), 'pens' => '', 'ts' => $e['ts'], 'url' => $e['url'], 'open' => false);
        foreach (array('home', 'away') as $side) {
            if ($e[$side]['score'] !== '') {
                $ties[$key]['sum'][$e[$side]['id']] = ($ties[$key]['sum'][$e[$side]['id']] ?? 0) + (int) $e[$side]['score'];
            }
        }
        $ties[$key]['pens'] = str_starts_with($e['note'], 'Luân lưu') ? $e['note'] : $ties[$key]['pens'];
        $ties[$key]['url'] = $e['url'] !== '' ? $e['url'] : $ties[$key]['url'];
        $ties[$key]['open'] = $ties[$key]['open'] || $e['state'] !== 'ft';
    }
    return array_values($ties);
}

function s215_cup_tree(array $events): array
{
    $rounds = array('Vòng 1/8' => 8, 'Tứ kết' => 4, 'Bán kết' => 2, 'Chung kết' => 1);
    $tree = array();
    foreach ($rounds as $name => $size) {
        $tree[$name] = array_slice(s215_cup_ties(array_filter($events, fn ($e) => $e['round'] === $name)), 0, $size);
    }
    $names = array_keys($rounds);
    for ($i = 2; $i >= 0; $i--) {
        $left = $tree[$names[$i]];
        $sorted = array();
        foreach ($tree[$names[$i + 1]] as $k => $parent) {
            foreach (array_keys($parent['teams'] ?? array()) as $j => $team) {
                foreach ($left as $n => $tie) {
                    if (isset($tie['teams'][$team])) {
                        $sorted[$k * 2 + $j] = $tie;
                        unset($left[$n]);
                        break;
                    }
                }
            }
        }
        for ($k = 0; $k < $rounds[$names[$i]]; $k++) {
            $sorted[$k] ??= $left ? array_shift($left) : array();
        }
        ksort($sorted);
        $tree[$names[$i]] = $sorted;
    }
    return $tree;
}

function s215_branch(array $rows, string $note = '', string $url = ''): string
{
    $html = '';
    foreach ($rows as [$mark, $team, $sum, $won]) {
        $html .= '<span class="s215-branch-row' . ($won ? ' s215-branch-won' : '') . '">' . ($mark !== '' ? '<i>' . esc_html($mark) . '</i>' : '') . ($team ? s215_logo($team, 18) . '<span>' . esc_html($team['name']) . '</span>' : '<span class="s215-zero">' . esc_html($sum) . '</span>') . ($team && $sum !== '' ? '<b>' . esc_html($sum) . '</b>' : '') . '</span>';
    }
    $html .= $note !== '' ? '<small>' . esc_html($note) . '</small>' : '';
    return '<li>' . ($url !== '' ? '<a class="s215-branch" href="' . esc_url($url) . '">' . $html . '</a>' : '<div class="s215-branch">' . $html . '</div>') . '</li>';
}

function s215_branch_tie(array $tie): string
{
    if (!$tie) {
        return s215_branch(array(array('', null, 'Chờ đội thắng', false), array('', null, 'Chờ đội thắng', false)));
    }
    $ids = array_keys($tie['teams']);
    $sum = fn (int $id) => (string) ($tie['sum'][$id] ?? '');
    $won = fn (int $a, int $b) => !$tie['open'] && ($tie['sum'][$a] ?? 0) > ($tie['sum'][$b] ?? 0);
    $rows = array(array('', $tie['teams'][$ids[0]], $sum($ids[0]), $won($ids[0], $ids[1])), array('', $tie['teams'][$ids[1]], $sum($ids[1]), $won($ids[1], $ids[0])));
    return s215_branch($rows, $tie['open'] ? s215_time('H:i d/m', $tie['ts']) : $tie['pens'], $tie['url']);
}

function s215_tree_real(array $tree): string
{
    $col = fn (string $name, int $from, int $size, string $class) => '<ol class="' . $class . '" aria-label="' . esc_attr($name) . '">' . implode('', array_map('s215_branch_tie', array_slice($tree[$name], $from, $size))) . '</ol>';
    $last = $tree['Chung kết'][0] ?? array();
    $half = fn (string $side, int $at) => '<div class="s215-half s215-half-' . $side . '">' . $col('Vòng 1/8', $at * 4, 4, 's215-column s215-column-pairs') . $col('Tứ kết', $at * 2, 2, 's215-column s215-column-pairs') . $col('Bán kết', $at, 1, 's215-column') . '</div>';
    return '<div class="s215-tree s215-tree-real">' . $half('left', 0) . '<div class="s215-final">' . s215_cup_icon() . '<h2>Chung kết</h2><ol>' . s215_branch_tie($last) . '</ol></div>' . $half('right', 1) . '</div>';
}

function s215_tree_draft(array $rows): string
{
    $team = fn (int $rank) => array((string) $rank, $rows[$rank - 1]['team'], '', false);
    $sides = array();
    foreach (S215_SEEDS as $side => $sets) {
        $first = $second = '';
        foreach ($sets as [$seed, $a, $b]) {
            $first .= s215_branch(array($team($a), $team($b)));
            $second .= s215_branch(array($team($seed), array('', null, 'Thắng cặp ' . $a . '–' . $b, false)));
        }
        $sides[$side] = '<div class="s215-half s215-half-' . $side . '"><ol class="s215-column s215-column-play" aria-label="Play-off">' . $first . '</ol><ol class="s215-column s215-column-pairs" aria-label="Vòng 1/8">' . $second . '</ol><ol class="s215-column s215-column-pairs s215-column-later" aria-label="Tứ kết">' . str_repeat('<li><span class="s215-branch-wait">Tứ kết</span></li>', 2) . '</ol><ol class="s215-column s215-column-later" aria-label="Bán kết"><li><span class="s215-branch-wait">Bán kết</span></li></ol></div>';
    }
    return '<div class="s215-tree">' . $sides['left'] . '<div class="s215-final">' . s215_cup_icon() . '<h2>Chung kết</h2></div>' . $sides['right'] . '</div>';
}

function s215_round_steps(array $rounds, string $now, string $key): string
{
    $html = '';
    foreach ($rounds as $name => $items) {
        if (!preg_match('/phân hạng|1\/(?:8|16)|kết/u', (string) $name)) {
            continue;
        }
        $times = array_column($items, 'ts');
        $days = array_unique(array(s215_time('d/m', min($times)), s215_time('d/m', max($times))));
        $left = count(array_filter($items, fn ($e) => $e['state'] === 'ns' || $e['state'] === 'live'));
        $html .= '<li><a href="' . esc_url(s215_view_link($key, s215_slug((string) $name))) . '"' . ((string) $name === $now ? ' aria-current="true"' : '') . '><b>' . esc_html(strtr((string) $name, array('Vòng phân hạng lượt' => 'Lượt'))) . '</b><span>' . esc_html(implode(' – ', $days)) . '</span><small>' . ($left ? 'Còn ' . $left . ' trận' : 'Đã đá xong') . '</small></a></li>';
    }
    return $html === '' ? '' : '<ol class="s215-order" data-scroll>' . $html . '</ol>';
}
