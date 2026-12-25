<?php
defined('ABSPATH') || exit;
$skdc_side = skdc_sidebar();
$skdc_featured = (array) apply_filters('skdc_side_leagues', skdc_featured());
$skdc_next = array_filter($skdc_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($skdc_next) :
    $rows = '';
    foreach (array_slice($skdc_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="skdc-nextup" title="%s"><time>%s</time><span class="skdc-nextup-sides"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($skdc_side['names'][(int) $m['lid']] ?? '')),
            esc_html(skdc_time((int) $m['ts'])),
            skdc_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            skdc_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo skdc_card('Sắp diễn ra', '<ul class="skdc-comings">' . $rows . '</ul>', skdc_url('fixtures'), 'Lịch');
endif;

if (!empty($skdc_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($skdc_featured as $lid => $l) {
        $has = !empty($skdc_side['tables'][$lid]);
        $panel_id = 'skdc-flank-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . skdc_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', skdc_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($skdc_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            skdc_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="skdc-compartment skdc-flank-bxh"><header class="skdc-compartment-upperbar"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="skdc-compartment-bulk"><div data-tabs><div class="skdc-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

