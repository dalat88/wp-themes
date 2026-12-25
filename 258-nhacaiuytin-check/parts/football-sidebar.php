<?php
defined('ABSPATH') || exit;
$ncc_side = ncc_sidebar();
$ncc_featured = (array) apply_filters('ncc_side_leagues', ncc_featured());
$ncc_next = array_filter($ncc_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($ncc_next) :
    $rows = '';
    foreach (array_slice($ncc_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="ncc-upcoming" title="%s"><time>%s</time><span class="ncc-upcoming-sides"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($ncc_side['names'][(int) $m['lid']] ?? '')),
            esc_html(ncc_time((int) $m['ts'])),
            ncc_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            ncc_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo ncc_card('Sắp diễn ra', '<ul class="ncc-followers">' . $rows . '</ul>', ncc_url('fixtures'), 'Lịch');
endif;

if (!empty($ncc_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($ncc_featured as $lid => $l) {
        $has = !empty($ncc_side['tables'][$lid]);
        $panel_id = 'ncc-beside-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . ncc_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', ncc_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($ncc_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            ncc_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="ncc-block ncc-beside-bxh"><header class="ncc-block-heading"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="ncc-block-content"><div data-tabs><div class="ncc-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

