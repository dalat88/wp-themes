<?php
defined('ABSPATH') || exit;
$kzcn_side = kzcn_sidebar();
$kzcn_featured = (array) apply_filters('kzcn_side_leagues', kzcn_featured());
$kzcn_next = array_filter($kzcn_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($kzcn_next) :
    $rows = '';
    foreach (array_slice($kzcn_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="kzcn-ahead" title="%s"><time>%s</time><span class="kzcn-ahead-clubs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($kzcn_side['names'][(int) $m['lid']] ?? '')),
            esc_html(kzcn_time((int) $m['ts'])),
            kzcn_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            kzcn_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo kzcn_card('Sắp diễn ra', '<ul class="kzcn-followers">' . $rows . '</ul>', kzcn_url('fixtures'), 'Lịch');
endif;

if (!empty($kzcn_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($kzcn_featured as $lid => $l) {
        $has = !empty($kzcn_side['tables'][$lid]);
        $panel_id = 'kzcn-edge-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . kzcn_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', kzcn_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($kzcn_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            kzcn_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="kzcn-compartment kzcn-edge-bxh"><header class="kzcn-compartment-heading"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="kzcn-compartment-inner"><div data-tabs><div class="kzcn-clubmarks" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

