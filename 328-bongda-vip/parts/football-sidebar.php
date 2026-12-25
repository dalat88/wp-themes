<?php
defined('ABSPATH') || exit;
$bzvi_side = bzvi_sidebar();
$bzvi_featured = (array) apply_filters('bzvi_side_leagues', bzvi_featured());
$bzvi_next = array_filter($bzvi_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bzvi_next) :
    $rows = '';
    foreach (array_slice($bzvi_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bzvi-later" title="%s"><time>%s</time><span class="bzvi-later-rivals"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bzvi_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bzvi_time((int) $m['ts'])),
            bzvi_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bzvi_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bzvi_card('Sắp diễn ra', '<ul class="bzvi-upcomings">' . $rows . '</ul>', bzvi_url('fixtures'), 'Lịch');
endif;

if (!empty($bzvi_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bzvi_featured as $lid => $l) {
        $has = !empty($bzvi_side['tables'][$lid]);
        $panel_id = 'bzvi-sidepart-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bzvi_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bzvi_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bzvi_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bzvi_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bzvi-tray bzvi-sidepart-bxh"><header class="bzvi-tray-frontline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bzvi-tray-inner"><div data-tabs><div class="bzvi-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

