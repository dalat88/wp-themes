<?php
defined('ABSPATH') || exit;
$tsh_side = tsh_sidebar();
$tsh_featured = (array) apply_filters('tsh_side_leagues', tsh_featured());
$tsh_next = array_filter($tsh_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($tsh_next) :
    $rows = '';
    foreach (array_slice($tsh_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="tsh-following" title="%s"><time>%s</time><span class="tsh-following-sides"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($tsh_side['names'][(int) $m['lid']] ?? '')),
            esc_html(tsh_time((int) $m['ts'])),
            tsh_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            tsh_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo tsh_card('Sắp diễn ra', '<ul class="tsh-futures">' . $rows . '</ul>', tsh_url('fixtures'), 'Lịch');
endif;

if (!empty($tsh_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($tsh_featured as $lid => $l) {
        $has = !empty($tsh_side['tables'][$lid]);
        $panel_id = 'tsh-lateral-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . tsh_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', tsh_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($tsh_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            tsh_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="tsh-compartment tsh-lateral-bxh"><header class="tsh-compartment-titlebar"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="tsh-compartment-bulk"><div data-tabs><div class="tsh-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

