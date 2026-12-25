<?php
defined('ABSPATH') || exit;
$gocu_side = gocu_sidebar();
$gocu_featured = (array) apply_filters('gocu_side_leagues', gocu_featured());
$gocu_next = array_filter($gocu_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($gocu_next) :
    $rows = '';
    foreach (array_slice($gocu_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="gocu-ahead" title="%s"><time>%s</time><span class="gocu-ahead-rivals"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($gocu_side['names'][(int) $m['lid']] ?? '')),
            esc_html(gocu_time((int) $m['ts'])),
            gocu_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            gocu_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo gocu_card('Sắp diễn ra', '<ul class="gocu-laterset">' . $rows . '</ul>', gocu_url('fixtures'), 'Lịch');
endif;

if (!empty($gocu_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($gocu_featured as $lid => $l) {
        $has = !empty($gocu_side['tables'][$lid]);
        $panel_id = 'gocu-flank-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . gocu_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', gocu_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($gocu_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            gocu_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="gocu-block gocu-flank-bxh"><header class="gocu-block-heading"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="gocu-block-content"><div data-tabs><div class="gocu-badges" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

