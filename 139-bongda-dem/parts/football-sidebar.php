<?php
defined('ABSPATH') || exit;
$bzde_side = bzde_sidebar();
$bzde_featured = (array) apply_filters('bzde_side_leagues', bzde_featured());
$bzde_next = array_filter($bzde_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bzde_next) :
    $rows = '';
    foreach (array_slice($bzde_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bzde-later" title="%s"><time>%s</time><span class="bzde-later-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bzde_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bzde_time((int) $m['ts'])),
            bzde_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bzde_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bzde_card('Sắp diễn ra', '<ul class="bzde-comings">' . $rows . '</ul>', bzde_url('fixtures'), 'Lịch');
endif;

if (!empty($bzde_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bzde_featured as $lid => $l) {
        $has = !empty($bzde_side['tables'][$lid]);
        $panel_id = 'bzde-sidepart-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bzde_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bzde_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bzde_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bzde_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bzde-compartment bzde-sidepart-bxh"><header class="bzde-compartment-frontline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bzde-compartment-core"><div data-tabs><div class="bzde-insignias" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

