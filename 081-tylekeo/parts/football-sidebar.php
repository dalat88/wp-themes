<?php
defined('ABSPATH') || exit;
$tlk_side = tlk_sidebar();
$tlk_featured = (array) apply_filters('tlk_side_leagues', tlk_featured());
$tlk_next = array_filter($tlk_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($tlk_next) :
    $rows = '';
    foreach (array_slice($tlk_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="tlk-nextup" title="%s"><time>%s</time><span class="tlk-nextup-rivals"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($tlk_side['names'][(int) $m['lid']] ?? '')),
            esc_html(tlk_time((int) $m['ts'])),
            tlk_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            tlk_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo tlk_card('Sắp diễn ra', '<ul class="tlk-followers">' . $rows . '</ul>', tlk_url('fixtures'), 'Lịch');
endif;

if (!empty($tlk_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($tlk_featured as $lid => $l) {
        $has = !empty($tlk_side['tables'][$lid]);
        $panel_id = 'tlk-sidepart-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . tlk_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', tlk_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($tlk_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            tlk_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="tlk-tray tlk-sidepart-bxh"><header class="tlk-tray-masthead"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="tlk-tray-middle"><div data-tabs><div class="tlk-clubmarks" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

