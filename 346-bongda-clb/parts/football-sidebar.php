<?php
defined('ABSPATH') || exit;
$bzcl_side = bzcl_sidebar();
$bzcl_featured = (array) apply_filters('bzcl_side_leagues', bzcl_featured());
$bzcl_next = array_filter($bzcl_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bzcl_next) :
    $rows = '';
    foreach (array_slice($bzcl_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bzcl-upcoming" title="%s"><time>%s</time><span class="bzcl-upcoming-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bzcl_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bzcl_time((int) $m['ts'])),
            bzcl_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bzcl_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bzcl_card('Sắp diễn ra', '<ul class="bzcl-followers">' . $rows . '</ul>', bzcl_url('fixtures'), 'Lịch');
endif;

if (!empty($bzcl_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bzcl_featured as $lid => $l) {
        $has = !empty($bzcl_side['tables'][$lid]);
        $panel_id = 'bzcl-edge-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bzcl_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bzcl_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bzcl_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bzcl_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bzcl-shelf bzcl-edge-bxh"><header class="bzcl-shelf-caption"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bzcl-shelf-middle"><div data-tabs><div class="bzcl-badges" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

