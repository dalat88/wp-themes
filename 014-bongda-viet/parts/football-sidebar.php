<?php
defined('ABSPATH') || exit;
$bdvn_side = bdvn_sidebar();
$bdvn_featured = (array) apply_filters('bdvn_side_leagues', bdvn_featured());
$bdvn_next = array_filter($bdvn_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bdvn_next) :
    $rows = '';
    foreach (array_slice($bdvn_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bdvn-ahead" title="%s"><time>%s</time><span class="bdvn-ahead-rivals"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bdvn_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bdvn_time((int) $m['ts'])),
            bdvn_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bdvn_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bdvn_card('Sắp diễn ra', '<ul class="bdvn-futures">' . $rows . '</ul>', bdvn_url('fixtures'), 'Lịch');
endif;

if (!empty($bdvn_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bdvn_featured as $lid => $l) {
        $has = !empty($bdvn_side['tables'][$lid]);
        $panel_id = 'bdvn-edge-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bdvn_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bdvn_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bdvn_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bdvn_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bdvn-slab bdvn-edge-bxh"><header class="bdvn-slab-capline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bdvn-slab-content"><div data-tabs><div class="bdvn-insignias" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

