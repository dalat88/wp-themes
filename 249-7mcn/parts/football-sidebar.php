<?php
defined('ABSPATH') || exit;
$mcn_side = mcn_sidebar();
$mcn_featured = (array) apply_filters('mcn_side_leagues', mcn_featured());
$mcn_next = array_filter($mcn_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($mcn_next) :
    $rows = '';
    foreach (array_slice($mcn_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="mcn-nextup" title="%s"><time>%s</time><span class="mcn-nextup-clubs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($mcn_side['names'][(int) $m['lid']] ?? '')),
            esc_html(mcn_time((int) $m['ts'])),
            mcn_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            mcn_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo mcn_card('Sắp diễn ra', '<ul class="mcn-laterset">' . $rows . '</ul>', mcn_url('fixtures'), 'Lịch');
endif;

if (!empty($mcn_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($mcn_featured as $lid => $l) {
        $has = !empty($mcn_side['tables'][$lid]);
        $panel_id = 'mcn-beside-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . mcn_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', mcn_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($mcn_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            mcn_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="mcn-frame mcn-beside-bxh"><header class="mcn-frame-capline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="mcn-frame-bulk"><div data-tabs><div class="mcn-badges" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

