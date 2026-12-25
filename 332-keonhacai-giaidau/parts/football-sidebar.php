<?php
defined('ABSPATH') || exit;
$kngd_side = kngd_sidebar();
$kngd_featured = (array) apply_filters('kngd_side_leagues', kngd_featured());
$kngd_next = array_filter($kngd_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($kngd_next) :
    $rows = '';
    foreach (array_slice($kngd_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="kngd-nextup" title="%s"><time>%s</time><span class="kngd-nextup-rivals"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($kngd_side['names'][(int) $m['lid']] ?? '')),
            esc_html(kngd_time((int) $m['ts'])),
            kngd_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            kngd_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo kngd_card('Sắp diễn ra', '<ul class="kngd-futures">' . $rows . '</ul>', kngd_url('fixtures'), 'Lịch');
endif;

if (!empty($kngd_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($kngd_featured as $lid => $l) {
        $has = !empty($kngd_side['tables'][$lid]);
        $panel_id = 'kngd-lateral-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . kngd_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', kngd_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($kngd_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            kngd_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="kngd-unit kngd-lateral-bxh"><header class="kngd-unit-lintel"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="kngd-unit-inner"><div data-tabs><div class="kngd-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

