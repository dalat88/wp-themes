<?php
defined('ABSPATH') || exit;
$tll_side = tll_sidebar();
$tll_featured = (array) apply_filters('tll_side_leagues', tll_featured());
$tll_next = array_filter($tll_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($tll_next) :
    $rows = '';
    foreach (array_slice($tll_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="tll-later" title="%s"><time>%s</time><span class="tll-later-rivals"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($tll_side['names'][(int) $m['lid']] ?? '')),
            esc_html(tll_time((int) $m['ts'])),
            tll_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            tll_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo tll_card('Sắp diễn ra', '<ul class="tll-laterset">' . $rows . '</ul>', tll_url('fixtures'), 'Lịch');
endif;

if (!empty($tll_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($tll_featured as $lid => $l) {
        $has = !empty($tll_side['tables'][$lid]);
        $panel_id = 'tll-edge-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . tll_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', tll_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($tll_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            tll_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="tll-slab tll-edge-bxh"><header class="tll-slab-upperbar"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="tll-slab-middle"><div data-tabs><div class="tll-coats" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

