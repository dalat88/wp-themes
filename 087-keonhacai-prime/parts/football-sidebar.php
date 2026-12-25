<?php
defined('ABSPATH') || exit;
$knpr_side = knpr_sidebar();
$knpr_featured = (array) apply_filters('knpr_side_leagues', knpr_featured());
$knpr_next = array_filter($knpr_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($knpr_next) :
    $rows = '';
    foreach (array_slice($knpr_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="knpr-after" title="%s"><time>%s</time><span class="knpr-after-sides"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($knpr_side['names'][(int) $m['lid']] ?? '')),
            esc_html(knpr_time((int) $m['ts'])),
            knpr_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            knpr_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo knpr_card('Sắp diễn ra', '<ul class="knpr-futures">' . $rows . '</ul>', knpr_url('fixtures'), 'Lịch');
endif;

if (!empty($knpr_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($knpr_featured as $lid => $l) {
        $has = !empty($knpr_side['tables'][$lid]);
        $panel_id = 'knpr-sidepart-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . knpr_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', knpr_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($knpr_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            knpr_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="knpr-slab knpr-sidepart-bxh"><header class="knpr-slab-titlebar"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="knpr-slab-core"><div data-tabs><div class="knpr-insignias" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

