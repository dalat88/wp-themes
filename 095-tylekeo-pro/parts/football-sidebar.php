<?php
defined('ABSPATH') || exit;
$tlp_side = tlp_sidebar();
$tlp_featured = (array) apply_filters('tlp_side_leagues', tlp_featured());
$tlp_next = array_filter($tlp_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($tlp_next) :
    $rows = '';
    foreach (array_slice($tlp_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="tlp-nextup" title="%s"><time>%s</time><span class="tlp-nextup-rivals"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($tlp_side['names'][(int) $m['lid']] ?? '')),
            esc_html(tlp_time((int) $m['ts'])),
            tlp_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            tlp_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo tlp_card('Sắp diễn ra', '<ul class="tlp-comings">' . $rows . '</ul>', tlp_url('fixtures'), 'Lịch');
endif;

if (!empty($tlp_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($tlp_featured as $lid => $l) {
        $has = !empty($tlp_side['tables'][$lid]);
        $panel_id = 'tlp-beside-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . tlp_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', tlp_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($tlp_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            tlp_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="tlp-pane tlp-beside-bxh"><header class="tlp-pane-toprow"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="tlp-pane-inner"><div data-tabs><div class="tlp-coats" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

