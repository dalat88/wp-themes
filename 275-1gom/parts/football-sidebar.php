<?php
defined('ABSPATH') || exit;
$gom_side = gom_sidebar();
$gom_featured = (array) apply_filters('gom_side_leagues', gom_featured());
$gom_next = array_filter($gom_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($gom_next) :
    $rows = '';
    foreach (array_slice($gom_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="gom-nextup" title="%s"><time>%s</time><span class="gom-nextup-clubs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($gom_side['names'][(int) $m['lid']] ?? '')),
            esc_html(gom_time((int) $m['ts'])),
            gom_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            gom_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo gom_card('Sắp diễn ra', '<ul class="gom-followers">' . $rows . '</ul>', gom_url('fixtures'), 'Lịch');
endif;

if (!empty($gom_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($gom_featured as $lid => $l) {
        $has = !empty($gom_side['tables'][$lid]);
        $panel_id = 'gom-wing-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . gom_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', gom_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($gom_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            gom_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="gom-module gom-wing-bxh"><header class="gom-module-caption"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="gom-module-middle"><div data-tabs><div class="gom-shields" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

