<?php
defined('ABSPATH') || exit;

function s263_ui_event(array $e): string
{
    $half = fn (array $t, string $side) => '<span class="s263-slab-' . $side . ($t['win'] ? ' s263-slab-won' : '') . '"><span>' . s263_logo($t, 28) . '<b>' . esc_html($t['name']) . '</b></span></span>';
    $score = s263_event_score($e, '-');
    $mid = $score === '-' ? ($e['state'] === 'ns' ? s263_time('H:i', $e['ts']) : $e['label']) : $score;
    $say = $e['state'] === 'live' || $e['label'] === 'Luân lưu' || $e['label'] === 'Sau hiệp phụ' ? $e['label'] : s263_time('d/m', $e['ts']);
    return s263_event_open($e, 's263-slab') . $half($e['home'], 'home') . '<span class="s263-slab-mid"><span><b>' . esc_html($mid) . '</b><small>' . esc_html($say) . '</small></span></span>' . $half($e['away'], 'away') . s263_event_close($e);
}

function s263_ui_post(array $p): string
{
    return '<article class="s263-matchbook"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s263_time('c', $p['ts'])) . '">' . s263_time('d/m/Y', $p['ts']) . '</time></article>';
}

function s263_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s263-document-head s263-strike"><div><h1 class="s263-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s263-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div>' . s263_crumbs() . '</header>';
}

function s263_hearth_zone(array $r, int $size): string
{
    if ($size === 36) {
        return (int) $r['rk'] < 9 ? 'Vào thẳng vòng 1/8' : ((int) $r['rk'] < 25 ? 'Đá play-off' : 'Dừng lại');
    }
    return $r['zone'][1] !== '' ? $r['zone'][1] : 'Không vào nhóm nào';
}

function s263_heat_class(int $points, int $top): string
{
    return 's263-burn-' . (int) ceil(6 * $points / max(1, $top));
}

function s263_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    $top = max(array(1, ...array_map('intval', array_column($group['rows'], 'pts'))));
    $cut = '';
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $i => $r) {
        $gd = (int) $r['gd'];
        $pts = (int) $r['pts'];
        $rows .= '<tr class="' . s263_heat_class($pts, $top) . ($i && s263_hearth_zone($r, count($group['rows'])) !== $cut ? ' s263-firebreak' : '') . '"><td class="s263-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s263_who($r['team'], 24) . '</th><td class="s263-burn"><svg viewBox="0 0 100 20" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0H' . round(6 + 88 * $pts / $top, 1) . 'L' . round(88 * $pts / $top, 1) . ' 20H0z"/></svg><b>' . $pts . '</b></td><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s263-large">' . (int) $r['w'] . '-' . (int) $r['d'] . '-' . (int) $r['l'] . '</td><td class="s263-large">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td>' . ($wide ? '<td class="s263-large">' . s263_form_marks($r['form']) . '</td>' : '') . '</tr>';
        $cut = s263_hearth_zone($r, count($group['rows']));
    }
    return '<div class="s263-swipe"><table class="s263-rank s263-embers">' . (preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col">Điểm</th><th scope="col"><abbr title="Số trận">Tr</abbr></th>'
        . ($wide ? '<th scope="col" class="s263-large">Thắng-hoà-thua</th><th scope="col" class="s263-large">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th>' . ($wide ? '<th scope="col" class="s263-large">5 trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s263_rank_keys(array $group): string
{
    $sets = array();
    foreach ($group['rows'] as $r) {
        $sets[s263_hearth_zone($r, count($group['rows']))][] = (int) $r['rk'];
    }
    $html = '';
    foreach (count($sets) > 1 ? $sets : array() as $name => $ranks) {
        $html .= '<li><b>' . (count($ranks) > 1 ? min($ranks) . '–' . max($ranks) : $ranks[0]) . '</b> ' . esc_html((string) $name) . '</li>';
    }
    return $html === '' ? '' : '<ul class="s263-fuel">' . $html . '</ul>';
}

function s263_match_head(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t, string $k) => '<div class="s263-blaze-' . $k . '"><div>' . s263_logo($t, 88) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div></div>';
    $meta = array_filter(array($e['round'], s263_weekday(s263_time('Y-m-d', $e['ts'])) . ' ' . s263_time('d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s263-blaze s263-is-' . esc_attr($e['state']) . '">' . $side($e['home'], 'home') . $side($e['away'], 'away') . '<div class="s263-blaze-mid"><div><strong>' . esc_html($e['state'] === 'ns' ? s263_time('H:i', $e['ts']) : s263_event_score($e, '-')) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s263_day_label(s263_time('Y-m-d', $e['ts'])) : $e['label']) . '</span></div></div></div><ul class="s263-blaze-meta"><li>' . implode('</li><li>', array_map('esc_html', $meta)) . '</li>' . ($e['note'] !== '' ? '<li>' . esc_html($e['note']) . '</li>' : '') . '</ul>';
}
