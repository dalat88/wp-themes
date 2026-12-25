<?php
defined('ABSPATH') || exit;

function s138_ui_event(array $e): string
{
    $open = s138_event_score($e, '') === '';
    $day = s138_time($e['ts'] < time() - 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
    $bead = fn (array $t, array $o) => '<b class="s138-ref-' . ($t['win'] ? 'up' : ($o['win'] ? 'down' : 'mid')) . '">' . esc_html((string) $t['score']) . '</b>';
    return s138_event_open($e, 's138-ref')
        . '<span class="s138-ref-team s138-ref-home"><span>' . esc_html($e['home']['name']) . '</span>' . s138_logo($e['home'], 26) . '</span>'
        . '<span class="s138-ref-beads">' . ($open ? '<b class="s138-ref-next">' . esc_html(s138_time('H:i', $e['ts'])) . '</b>' : $bead($e['home'], $e['away']) . $bead($e['away'], $e['home'])) . '</span>'
        . '<span class="s138-ref-team">' . s138_logo($e['away'], 26) . '<span>' . esc_html($e['away']['name']) . '</span></span>'
        . '<small>' . esc_html($e['state'] === 'ns' || $e['state'] === 'ft' ? $day : $e['label']) . '</small>'
        . s138_event_close($e);
}

function s138_ui_post(array $p): string
{
    return '<article class="s138-charm"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '</p><time datetime="' . esc_attr(s138_time('c', $p['ts'])) . '">' . esc_html(s138_time('d/m', $p['ts'])) . '</time></a></article>';
}

function s138_string(array $form, string $name): string
{
    $count = count($form);
    if (!$count) {
        return '';
    }
    $level = array('W' => 22, 'D' => 50, 'L' => 78);
    $word = array('W' => 'thắng', 'D' => 'hoà', 'L' => 'thua');
    $path = 'M0 50';
    $x = 0;
    $y = 50;
    $beads = '';
    foreach ($form as $i => $f) {
        $nx = round(100 * ($i + 0.5) / $count, 2);
        $ny = $level[$f['r']];
        $half = round(($x + $nx) / 2, 2);
        $path .= " C$half $y $half $ny $nx $ny";
        [$x, $y] = array($nx, $ny);
        $gap = min(4, max(1, abs((int) $f['e']['home']['score'] - (int) $f['e']['away']['score'])));
        $beads .= '<li class="s138-pearl s138-pearl-' . strtolower($f['r']) . ' s138-pearl-size' . $gap . '"><i>' . esc_html((int) $f['e']['home']['score'] . '-' . (int) $f['e']['away']['score']) . '</i><span class="s138-sr">' . esc_html($word[$f['r']] . ', ' . s138_event_words($f['e'])) . '</span></li>';
    }
    return '<div class="s138-wire"><svg viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><path d="' . $path . ' C' . round(($x + 100) / 2, 2) . ' ' . $y . ' ' . round(($x + 100) / 2, 2) . ' 50 100 50"/></svg><ol aria-label="' . esc_attr('Các trận gần nhất của ' . $name . ', mới nhất ở cuối') . '">' . $beads . '</ol></div>';
}

function s138_form_table(array $teams, int $max = 0): string
{
    $html = '';
    $set = s138_form_rows($teams, 10);
    foreach ($max ? array_slice($set, 0, $max) : $set as $t) {
        $name = $t['team']['name'];
        $html .= '<li class="s138-strand"><div class="s138-strand-who">' . s138_logo($t['team'], 36) . '<div>' . ($t['team']['url'] !== '' ? '<a href="' . esc_url($t['team']['url']) . '">' . esc_html($name) . '</a>' : '<b>' . esc_html($name) . '</b>') . '<small>' . $t['points'] . ' trên ' . 3 * $t['games'] . ' điểm</small></div></div>' . s138_string(array_slice($t['form'], -10), $name) . '</li>';
    }
    return '<ol class="s138-strands">' . $html . '</ol><p class="s138-strands-key"><span class="s138-key-w">Thắng</span><span class="s138-key-d">Hoà</span><span class="s138-key-l">Thua</span><span>Hạt càng to, cách biệt càng lớn. Trận mới nhất ở cuối dây.</span></p>';
}

function s138_run(array $form, string $set): int
{
    $n = 0;
    foreach (array_reverse($form) as $f) {
        if (!str_contains($set, $f['r'])) {
            break;
        }
        $n++;
    }
    return $n;
}

function s138_longest(array $leagues): array
{
    $kinds = array('W' => 'Thắng liền', 'WD' => 'Bất bại', 'DL' => 'Chưa thắng', 'L' => 'Thua liền');
    $best = array();
    foreach ($leagues as $league) {
        foreach (s138_fb_teams((int) $league)['items'] as $t) {
            foreach ($kinds as $set => $label) {
                $n = s138_run($t['form'], $set);
                if ($n > ($best[$set]['n'] ?? 1)) {
                    $best[$set] = array('n' => $n, 'label' => $label, 'team' => $t['team'], 'league' => $t['form'][0]['e']['league']['name'], 'marks' => array_column(array_slice($t['form'], -$n), 'r'));
                }
            }
        }
    }
    return array_filter(array_map(fn ($set) => $best[$set] ?? null, array_keys($kinds)));
}
