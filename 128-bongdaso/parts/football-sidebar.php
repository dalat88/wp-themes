<?php
defined('ABSPATH') || exit;
$bds_side = bds_sidebar();
$bds_featured = (array) apply_filters('bds_side_leagues', bds_featured());
$bds_next = array_filter($bds_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bds_next) :
    $rows = '';
    foreach (array_slice($bds_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bds-upcoming" title="%s"><time>%s</time><span class="bds-upcoming-opponents"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bds_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bds_time((int) $m['ts'])),
            bds_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bds_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bds_card('Sắp diễn ra', '<ul class="bds-followers">' . $rows . '</ul>', bds_url('fixtures'), 'Lịch');
endif;

if (!empty($bds_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bds_featured as $lid => $l) {
        $has = !empty($bds_side['tables'][$lid]);
        $panel_id = 'bds-sidepart-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bds_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bds_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bds_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bds_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bds-pane bds-sidepart-bxh"><header class="bds-pane-header"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bds-pane-core"><div data-tabs><div class="bds-shields" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

