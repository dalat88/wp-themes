<?php
defined('ABSPATH') || exit;
$knp_side = knp_sidebar();
$knp_featured = (array) apply_filters('knp_side_leagues', knp_featured());
$knp_next = array_filter($knp_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($knp_next) :
    $rows = '';
    foreach (array_slice($knp_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="knp-later" title="%s"><time>%s</time><span class="knp-later-rivals"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($knp_side['names'][(int) $m['lid']] ?? '')),
            esc_html(knp_time((int) $m['ts'])),
            knp_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            knp_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo knp_card('Sắp diễn ra', '<ul class="knp-aheadset">' . $rows . '</ul>', knp_url('fixtures'), 'Lịch');
endif;

if (!empty($knp_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($knp_featured as $lid => $l) {
        $has = !empty($knp_side['tables'][$lid]);
        $panel_id = 'knp-edge-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . knp_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', knp_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($knp_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            knp_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="knp-section knp-edge-bxh"><header class="knp-section-capline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="knp-section-content"><div data-tabs><div class="knp-coats" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

