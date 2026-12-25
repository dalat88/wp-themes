<?php
defined('ABSPATH') || exit;
$skgd_side = skgd_sidebar();
$skgd_featured = (array) apply_filters('skgd_side_leagues', skgd_featured());
$skgd_next = array_filter($skgd_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($skgd_next) :
    $rows = '';
    foreach (array_slice($skgd_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="skgd-later" title="%s"><time>%s</time><span class="skgd-later-clubs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($skgd_side['names'][(int) $m['lid']] ?? '')),
            esc_html(skgd_time((int) $m['ts'])),
            skgd_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            skgd_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo skgd_card('Sắp diễn ra', '<ul class="skgd-comings">' . $rows . '</ul>', skgd_url('fixtures'), 'Lịch');
endif;

if (!empty($skgd_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($skgd_featured as $lid => $l) {
        $has = !empty($skgd_side['tables'][$lid]);
        $panel_id = 'skgd-beside-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . skgd_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', skgd_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($skgd_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            skgd_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="skgd-tray skgd-beside-bxh"><header class="skgd-tray-frontline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="skgd-tray-middle"><div data-tabs><div class="skgd-shields" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

