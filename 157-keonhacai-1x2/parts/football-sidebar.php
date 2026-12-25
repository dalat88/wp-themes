<?php
defined('ABSPATH') || exit;
$knmw_side = knmw_sidebar();
$knmw_featured = (array) apply_filters('knmw_side_leagues', knmw_featured());
$knmw_next = array_filter($knmw_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($knmw_next) :
    $rows = '';
    foreach (array_slice($knmw_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="knmw-upcoming" title="%s"><time>%s</time><span class="knmw-upcoming-sides"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($knmw_side['names'][(int) $m['lid']] ?? '')),
            esc_html(knmw_time((int) $m['ts'])),
            knmw_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            knmw_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo knmw_card('Sắp diễn ra', '<ul class="knmw-laterset">' . $rows . '</ul>', knmw_url('fixtures'), 'Lịch');
endif;

if (!empty($knmw_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($knmw_featured as $lid => $l) {
        $has = !empty($knmw_side['tables'][$lid]);
        $panel_id = 'knmw-beside-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . knmw_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', knmw_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($knmw_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            knmw_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="knmw-slab knmw-beside-bxh"><header class="knmw-slab-titlebar"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="knmw-slab-middle"><div data-tabs><div class="knmw-badges" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

