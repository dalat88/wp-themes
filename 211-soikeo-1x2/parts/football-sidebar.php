<?php
defined('ABSPATH') || exit;
$skmw_side = skmw_sidebar();
$skmw_featured = (array) apply_filters('skmw_side_leagues', skmw_featured());
$skmw_next = array_filter($skmw_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($skmw_next) :
    $rows = '';
    foreach (array_slice($skmw_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="skmw-after" title="%s"><time>%s</time><span class="skmw-after-opponents"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($skmw_side['names'][(int) $m['lid']] ?? '')),
            esc_html(skmw_time((int) $m['ts'])),
            skmw_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            skmw_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo skmw_card('Sắp diễn ra', '<ul class="skmw-followers">' . $rows . '</ul>', skmw_url('fixtures'), 'Lịch');
endif;

if (!empty($skmw_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($skmw_featured as $lid => $l) {
        $has = !empty($skmw_side['tables'][$lid]);
        $panel_id = 'skmw-edge-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . skmw_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', skmw_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($skmw_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            skmw_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="skmw-frame skmw-edge-bxh"><header class="skmw-frame-toprow"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="skmw-frame-middle"><div data-tabs><div class="skmw-insignias" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

