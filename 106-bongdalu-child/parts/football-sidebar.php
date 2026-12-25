<?php
defined('ABSPATH') || exit;
$bdl_side = bdl_sidebar();
$bdl_featured = (array) apply_filters('bdl_side_leagues', bdl_featured());
$bdl_next = array_filter($bdl_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bdl_next) :
    $rows = '';
    foreach (array_slice($bdl_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bdl-after" title="%s"><time>%s</time><span class="bdl-after-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bdl_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bdl_time((int) $m['ts'])),
            bdl_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bdl_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bdl_card('Sắp diễn ra', '<ul class="bdl-aheadset">' . $rows . '</ul>', bdl_url('fixtures'), 'Lịch');
endif;

if (!empty($bdl_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bdl_featured as $lid => $l) {
        $has = !empty($bdl_side['tables'][$lid]);
        $panel_id = 'bdl-flank-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bdl_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bdl_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bdl_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bdl_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bdl-shelf bdl-flank-bxh"><header class="bdl-shelf-heading"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bdl-shelf-inner"><div data-tabs><div class="bdl-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

