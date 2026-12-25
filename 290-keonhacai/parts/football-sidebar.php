<?php
defined('ABSPATH') || exit;
$knc_side = knc_sidebar();
$knc_featured = (array) apply_filters('knc_side_leagues', knc_featured());
$knc_next = array_filter($knc_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($knc_next) :
    $rows = '';
    foreach (array_slice($knc_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="knc-nextup" title="%s"><time>%s</time><span class="knc-nextup-rivals"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($knc_side['names'][(int) $m['lid']] ?? '')),
            esc_html(knc_time((int) $m['ts'])),
            knc_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            knc_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo knc_card('Sắp diễn ra', '<ul class="knc-comings">' . $rows . '</ul>', knc_url('fixtures'), 'Lịch');
endif;

if (!empty($knc_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($knc_featured as $lid => $l) {
        $has = !empty($knc_side['tables'][$lid]);
        $panel_id = 'knc-flank-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . knc_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', knc_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($knc_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            knc_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="knc-compartment knc-flank-bxh"><header class="knc-compartment-crown"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="knc-compartment-content"><div data-tabs><div class="knc-clubmarks" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

