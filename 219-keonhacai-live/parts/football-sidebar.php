<?php
defined('ABSPATH') || exit;
$knl_side = knl_sidebar();
$knl_featured = (array) apply_filters('knl_side_leagues', knl_featured());
$knl_next = array_filter($knl_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($knl_next) :
    $rows = '';
    foreach (array_slice($knl_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="knl-later" title="%s"><time>%s</time><span class="knl-later-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($knl_side['names'][(int) $m['lid']] ?? '')),
            esc_html(knl_time((int) $m['ts'])),
            knl_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            knl_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo knl_card('Sắp diễn ra', '<ul class="knl-futures">' . $rows . '</ul>', knl_url('fixtures'), 'Lịch');
endif;

if (!empty($knl_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($knl_featured as $lid => $l) {
        $has = !empty($knl_side['tables'][$lid]);
        $panel_id = 'knl-lateral-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . knl_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', knl_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($knl_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            knl_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="knl-unit knl-lateral-bxh"><header class="knl-unit-heading"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="knl-unit-content"><div data-tabs><div class="knl-badges" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

