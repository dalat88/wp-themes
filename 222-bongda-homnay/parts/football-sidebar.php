<?php
defined('ABSPATH') || exit;
$bdhn_side = bdhn_sidebar();
$bdhn_featured = (array) apply_filters('bdhn_side_leagues', bdhn_featured());
$bdhn_next = array_filter($bdhn_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bdhn_next) :
    $rows = '';
    foreach (array_slice($bdhn_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bdhn-upcoming" title="%s"><time>%s</time><span class="bdhn-upcoming-opponents"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bdhn_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bdhn_time((int) $m['ts'])),
            bdhn_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bdhn_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bdhn_card('Sắp diễn ra', '<ul class="bdhn-futures">' . $rows . '</ul>', bdhn_url('fixtures'), 'Lịch');
endif;

if (!empty($bdhn_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bdhn_featured as $lid => $l) {
        $has = !empty($bdhn_side['tables'][$lid]);
        $panel_id = 'bdhn-edge-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bdhn_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bdhn_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bdhn_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bdhn_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bdhn-sheet bdhn-edge-bxh"><header class="bdhn-sheet-header"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bdhn-sheet-core"><div data-tabs><div class="bdhn-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

