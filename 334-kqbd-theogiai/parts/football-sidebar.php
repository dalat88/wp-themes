<?php
defined('ABSPATH') || exit;
$kztg_side = kztg_sidebar();
$kztg_featured = (array) apply_filters('kztg_side_leagues', kztg_featured());
$kztg_next = array_filter($kztg_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($kztg_next) :
    $rows = '';
    foreach (array_slice($kztg_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="kztg-nextup" title="%s"><time>%s</time><span class="kztg-nextup-pairs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($kztg_side['names'][(int) $m['lid']] ?? '')),
            esc_html(kztg_time((int) $m['ts'])),
            kztg_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            kztg_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo kztg_card('Sắp diễn ra', '<ul class="kztg-futures">' . $rows . '</ul>', kztg_url('fixtures'), 'Lịch');
endif;

if (!empty($kztg_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($kztg_featured as $lid => $l) {
        $has = !empty($kztg_side['tables'][$lid]);
        $panel_id = 'kztg-sidepart-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . kztg_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', kztg_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($kztg_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            kztg_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="kztg-pane kztg-sidepart-bxh"><header class="kztg-pane-upperbar"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="kztg-pane-inner"><div data-tabs><div class="kztg-badges" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

