<?php
defined('ABSPATH') || exit;
$tsk_side = tsk_sidebar();
$tsk_featured = (array) apply_filters('tsk_side_leagues', tsk_featured());
$tsk_next = array_filter($tsk_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($tsk_next) :
    $rows = '';
    foreach (array_slice($tsk_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="tsk-ahead" title="%s"><time>%s</time><span class="tsk-ahead-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($tsk_side['names'][(int) $m['lid']] ?? '')),
            esc_html(tsk_time((int) $m['ts'])),
            tsk_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            tsk_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo tsk_card('Sắp diễn ra', '<ul class="tsk-comings">' . $rows . '</ul>', tsk_url('fixtures'), 'Lịch');
endif;

if (!empty($tsk_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($tsk_featured as $lid => $l) {
        $has = !empty($tsk_side['tables'][$lid]);
        $panel_id = 'tsk-sidepart-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . tsk_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', tsk_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($tsk_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            tsk_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="tsk-bay tsk-sidepart-bxh"><header class="tsk-bay-crown"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="tsk-bay-content"><div data-tabs><div class="tsk-badges" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

