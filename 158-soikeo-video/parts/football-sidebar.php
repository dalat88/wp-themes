<?php
defined('ABSPATH') || exit;
$skvd_side = skvd_sidebar();
$skvd_featured = (array) apply_filters('skvd_side_leagues', skvd_featured());
$skvd_next = array_filter($skvd_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($skvd_next) :
    $rows = '';
    foreach (array_slice($skvd_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="skvd-after" title="%s"><time>%s</time><span class="skvd-after-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($skvd_side['names'][(int) $m['lid']] ?? '')),
            esc_html(skvd_time((int) $m['ts'])),
            skvd_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            skvd_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo skvd_card('Sắp diễn ra', '<ul class="skvd-upcomings">' . $rows . '</ul>', skvd_url('fixtures'), 'Lịch');
endif;

if (!empty($skvd_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($skvd_featured as $lid => $l) {
        $has = !empty($skvd_side['tables'][$lid]);
        $panel_id = 'skvd-sidepart-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . skvd_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', skvd_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($skvd_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            skvd_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="skvd-section skvd-sidepart-bxh"><header class="skvd-section-crown"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="skvd-section-core"><div data-tabs><div class="skvd-clubmarks" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

