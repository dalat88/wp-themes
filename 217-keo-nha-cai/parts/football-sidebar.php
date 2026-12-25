<?php
defined('ABSPATH') || exit;
$knk_side = knk_sidebar();
$knk_featured = (array) apply_filters('knk_side_leagues', knk_featured());
$knk_next = array_filter($knk_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($knk_next) :
    $rows = '';
    foreach (array_slice($knk_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="knk-nextup" title="%s"><time>%s</time><span class="knk-nextup-pairs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($knk_side['names'][(int) $m['lid']] ?? '')),
            esc_html(knk_time((int) $m['ts'])),
            knk_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            knk_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo knk_card('Sắp diễn ra', '<ul class="knk-laterset">' . $rows . '</ul>', knk_url('fixtures'), 'Lịch');
endif;

if (!empty($knk_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($knk_featured as $lid => $l) {
        $has = !empty($knk_side['tables'][$lid]);
        $panel_id = 'knk-flank-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . knk_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', knk_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($knk_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            knk_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="knk-sheet knk-flank-bxh"><header class="knk-sheet-lintel"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="knk-sheet-middle"><div data-tabs><div class="knk-insignias" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

