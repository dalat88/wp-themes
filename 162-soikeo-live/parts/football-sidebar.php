<?php
defined('ABSPATH') || exit;
$sklv_side = sklv_sidebar();
$sklv_featured = (array) apply_filters('sklv_side_leagues', sklv_featured());
$sklv_next = array_filter($sklv_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($sklv_next) :
    $rows = '';
    foreach (array_slice($sklv_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="sklv-after" title="%s"><time>%s</time><span class="sklv-after-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($sklv_side['names'][(int) $m['lid']] ?? '')),
            esc_html(sklv_time((int) $m['ts'])),
            sklv_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            sklv_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo sklv_card('Sắp diễn ra', '<ul class="sklv-comings">' . $rows . '</ul>', sklv_url('fixtures'), 'Lịch');
endif;

if (!empty($sklv_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($sklv_featured as $lid => $l) {
        $has = !empty($sklv_side['tables'][$lid]);
        $panel_id = 'sklv-flank-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . sklv_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', sklv_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($sklv_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            sklv_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="sklv-block sklv-flank-bxh"><header class="sklv-block-crown"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="sklv-block-middle"><div data-tabs><div class="sklv-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

