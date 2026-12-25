<?php
defined('ABSPATH') || exit;
$gosc_side = gosc_sidebar();
$gosc_featured = (array) apply_filters('gosc_side_leagues', gosc_featured());
$gosc_next = array_filter($gosc_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($gosc_next) :
    $rows = '';
    foreach (array_slice($gosc_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="gosc-ahead" title="%s"><time>%s</time><span class="gosc-ahead-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($gosc_side['names'][(int) $m['lid']] ?? '')),
            esc_html(gosc_time((int) $m['ts'])),
            gosc_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            gosc_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo gosc_card('Sắp diễn ra', '<ul class="gosc-laterset">' . $rows . '</ul>', gosc_url('fixtures'), 'Lịch');
endif;

if (!empty($gosc_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($gosc_featured as $lid => $l) {
        $has = !empty($gosc_side['tables'][$lid]);
        $panel_id = 'gosc-beside-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . gosc_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', gosc_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($gosc_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            gosc_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="gosc-unit gosc-beside-bxh"><header class="gosc-unit-toprow"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="gosc-unit-bulk"><div data-tabs><div class="gosc-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

