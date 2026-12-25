<?php
defined('ABSPATH') || exit;
$utbi_side = utbi_sidebar();
$utbi_featured = (array) apply_filters('utbi_side_leagues', utbi_featured());
$utbi_next = array_filter($utbi_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($utbi_next) :
    $rows = '';
    foreach (array_slice($utbi_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="utbi-later" title="%s"><time>%s</time><span class="utbi-later-sides"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($utbi_side['names'][(int) $m['lid']] ?? '')),
            esc_html(utbi_time((int) $m['ts'])),
            utbi_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            utbi_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo utbi_card('Sắp diễn ra', '<ul class="utbi-futures">' . $rows . '</ul>', utbi_url('fixtures'), 'Lịch');
endif;

if (!empty($utbi_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($utbi_featured as $lid => $l) {
        $has = !empty($utbi_side['tables'][$lid]);
        $panel_id = 'utbi-lateral-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . utbi_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', utbi_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($utbi_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            utbi_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="utbi-compartment utbi-lateral-bxh"><header class="utbi-compartment-lintel"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="utbi-compartment-core"><div data-tabs><div class="utbi-coats" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

