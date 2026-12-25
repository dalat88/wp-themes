<?php
defined('ABSPATH') || exit;
$bzke_side = bzke_sidebar();
$bzke_featured = (array) apply_filters('bzke_side_leagues', bzke_featured());
$bzke_next = array_filter($bzke_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bzke_next) :
    $rows = '';
    foreach (array_slice($bzke_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bzke-nextup" title="%s"><time>%s</time><span class="bzke-nextup-opponents"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bzke_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bzke_time((int) $m['ts'])),
            bzke_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bzke_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bzke_card('Sắp diễn ra', '<ul class="bzke-upcomings">' . $rows . '</ul>', bzke_url('fixtures'), 'Lịch');
endif;

if (!empty($bzke_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bzke_featured as $lid => $l) {
        $has = !empty($bzke_side['tables'][$lid]);
        $panel_id = 'bzke-edge-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bzke_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bzke_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bzke_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bzke_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bzke-section bzke-edge-bxh"><header class="bzke-section-heading"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bzke-section-bulk"><div data-tabs><div class="bzke-shields" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

