<?php
defined('ABSPATH') || exit;
$knli_side = knli_sidebar();
$knli_featured = (array) apply_filters('knli_side_leagues', knli_featured());
$knli_next = array_filter($knli_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($knli_next) :
    $rows = '';
    foreach (array_slice($knli_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="knli-upcoming" title="%s"><time>%s</time><span class="knli-upcoming-opponents"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($knli_side['names'][(int) $m['lid']] ?? '')),
            esc_html(knli_time((int) $m['ts'])),
            knli_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            knli_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo knli_card('Sắp diễn ra', '<ul class="knli-laterset">' . $rows . '</ul>', knli_url('fixtures'), 'Lịch');
endif;

if (!empty($knli_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($knli_featured as $lid => $l) {
        $has = !empty($knli_side['tables'][$lid]);
        $panel_id = 'knli-sidepart-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . knli_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', knli_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($knli_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            knli_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="knli-frame knli-sidepart-bxh"><header class="knli-frame-lintel"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="knli-frame-inner"><div data-tabs><div class="knli-clubmarks" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

