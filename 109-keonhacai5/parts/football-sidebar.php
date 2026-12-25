<?php
defined('ABSPATH') || exit;
$knm_side = knm_sidebar();
$knm_featured = (array) apply_filters('knm_side_leagues', knm_featured());
$knm_next = array_filter($knm_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($knm_next) :
    $rows = '';
    foreach (array_slice($knm_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="knm-later" title="%s"><time>%s</time><span class="knm-later-sides"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($knm_side['names'][(int) $m['lid']] ?? '')),
            esc_html(knm_time((int) $m['ts'])),
            knm_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            knm_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo knm_card('Sắp diễn ra', '<ul class="knm-upcomings">' . $rows . '</ul>', knm_url('fixtures'), 'Lịch');
endif;

if (!empty($knm_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($knm_featured as $lid => $l) {
        $has = !empty($knm_side['tables'][$lid]);
        $panel_id = 'knm-flank-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . knm_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', knm_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($knm_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            knm_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="knm-section knm-flank-bxh"><header class="knm-section-crown"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="knm-section-bulk"><div data-tabs><div class="knm-coats" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

