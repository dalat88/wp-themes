<?php
defined('ABSPATH') || exit;
$blu_side = blu_sidebar();
$blu_featured = (array) apply_filters('blu_side_leagues', blu_featured());
$blu_next = array_filter($blu_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($blu_next) :
    $rows = '';
    foreach (array_slice($blu_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="blu-following" title="%s"><time>%s</time><span class="blu-following-opponents"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($blu_side['names'][(int) $m['lid']] ?? '')),
            esc_html(blu_time((int) $m['ts'])),
            blu_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            blu_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo blu_card('Sắp diễn ra', '<ul class="blu-upcomings">' . $rows . '</ul>', blu_url('fixtures'), 'Lịch');
endif;

if (!empty($blu_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($blu_featured as $lid => $l) {
        $has = !empty($blu_side['tables'][$lid]);
        $panel_id = 'blu-beside-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . blu_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', blu_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($blu_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            blu_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="blu-module blu-beside-bxh"><header class="blu-module-frontline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="blu-module-inner"><div data-tabs><div class="blu-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

