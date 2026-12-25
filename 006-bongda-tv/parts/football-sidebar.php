<?php
defined('ABSPATH') || exit;
$bdtv_side = bdtv_sidebar();
$bdtv_featured = (array) apply_filters('bdtv_side_leagues', bdtv_featured());
$bdtv_next = array_filter($bdtv_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bdtv_next) :
    $rows = '';
    foreach (array_slice($bdtv_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bdtv-following" title="%s"><time>%s</time><span class="bdtv-following-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bdtv_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bdtv_time((int) $m['ts'])),
            bdtv_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bdtv_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bdtv_card('Sắp diễn ra', '<ul class="bdtv-aheadset">' . $rows . '</ul>', bdtv_url('fixtures'), 'Lịch');
endif;

if (!empty($bdtv_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bdtv_featured as $lid => $l) {
        $has = !empty($bdtv_side['tables'][$lid]);
        $panel_id = 'bdtv-flank-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bdtv_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bdtv_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bdtv_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bdtv_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bdtv-frame bdtv-flank-bxh"><header class="bdtv-frame-upperbar"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bdtv-frame-middle"><div data-tabs><div class="bdtv-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

