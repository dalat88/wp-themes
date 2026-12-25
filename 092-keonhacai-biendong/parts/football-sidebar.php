<?php
defined('ABSPATH') || exit;
$knbd_side = knbd_sidebar();
$knbd_featured = (array) apply_filters('knbd_side_leagues', knbd_featured());
$knbd_next = array_filter($knbd_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($knbd_next) :
    $rows = '';
    foreach (array_slice($knbd_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="knbd-following" title="%s"><time>%s</time><span class="knbd-following-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($knbd_side['names'][(int) $m['lid']] ?? '')),
            esc_html(knbd_time((int) $m['ts'])),
            knbd_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            knbd_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo knbd_card('Sắp diễn ra', '<ul class="knbd-followers">' . $rows . '</ul>', knbd_url('fixtures'), 'Lịch');
endif;

if (!empty($knbd_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($knbd_featured as $lid => $l) {
        $has = !empty($knbd_side['tables'][$lid]);
        $panel_id = 'knbd-flank-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . knbd_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', knbd_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($knbd_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            knbd_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="knbd-module knbd-flank-bxh"><header class="knbd-module-crown"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="knbd-module-inner"><div data-tabs><div class="knbd-clubmarks" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

