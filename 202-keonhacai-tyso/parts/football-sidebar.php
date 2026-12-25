<?php
defined('ABSPATH') || exit;
$knlv_side = knlv_sidebar();
$knlv_featured = (array) apply_filters('knlv_side_leagues', knlv_featured());
$knlv_next = array_filter($knlv_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($knlv_next) :
    $rows = '';
    foreach (array_slice($knlv_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="knlv-upcoming" title="%s"><time>%s</time><span class="knlv-upcoming-pairs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($knlv_side['names'][(int) $m['lid']] ?? '')),
            esc_html(knlv_time((int) $m['ts'])),
            knlv_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            knlv_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo knlv_card('Sắp diễn ra', '<ul class="knlv-laterset">' . $rows . '</ul>', knlv_url('fixtures'), 'Lịch');
endif;

if (!empty($knlv_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($knlv_featured as $lid => $l) {
        $has = !empty($knlv_side['tables'][$lid]);
        $panel_id = 'knlv-lateral-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . knlv_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', knlv_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($knlv_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            knlv_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="knlv-shelf knlv-lateral-bxh"><header class="knlv-shelf-caption"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="knlv-shelf-core"><div data-tabs><div class="knlv-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

