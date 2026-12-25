<?php
defined('ABSPATH') || exit;
$knou_side = knou_sidebar();
$knou_featured = (array) apply_filters('knou_side_leagues', knou_featured());
$knou_next = array_filter($knou_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($knou_next) :
    $rows = '';
    foreach (array_slice($knou_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="knou-nextup" title="%s"><time>%s</time><span class="knou-nextup-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($knou_side['names'][(int) $m['lid']] ?? '')),
            esc_html(knou_time((int) $m['ts'])),
            knou_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            knou_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo knou_card('Sắp diễn ra', '<ul class="knou-laterset">' . $rows . '</ul>', knou_url('fixtures'), 'Lịch');
endif;

if (!empty($knou_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($knou_featured as $lid => $l) {
        $has = !empty($knou_side['tables'][$lid]);
        $panel_id = 'knou-sidepart-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . knou_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', knou_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($knou_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            knou_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="knou-tray knou-sidepart-bxh"><header class="knou-tray-frontline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="knou-tray-content"><div data-tabs><div class="knou-badges" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

