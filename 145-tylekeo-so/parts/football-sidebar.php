<?php
defined('ABSPATH') || exit;
$tls_side = tls_sidebar();
$tls_featured = (array) apply_filters('tls_side_leagues', tls_featured());
$tls_next = array_filter($tls_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($tls_next) :
    $rows = '';
    foreach (array_slice($tls_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="tls-upcoming" title="%s"><time>%s</time><span class="tls-upcoming-clubs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($tls_side['names'][(int) $m['lid']] ?? '')),
            esc_html(tls_time((int) $m['ts'])),
            tls_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            tls_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo tls_card('Sắp diễn ra', '<ul class="tls-aheadset">' . $rows . '</ul>', tls_url('fixtures'), 'Lịch');
endif;

if (!empty($tls_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($tls_featured as $lid => $l) {
        $has = !empty($tls_side['tables'][$lid]);
        $panel_id = 'tls-edge-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . tls_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', tls_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($tls_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            tls_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="tls-tray tls-edge-bxh"><header class="tls-tray-heading"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="tls-tray-bulk"><div data-tabs><div class="tls-insignias" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

