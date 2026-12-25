<?php
defined('ABSPATH') || exit;
$bzba_side = bzba_sidebar();
$bzba_featured = (array) apply_filters('bzba_side_leagues', bzba_featured());
$bzba_next = array_filter($bzba_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bzba_next) :
    $rows = '';
    foreach (array_slice($bzba_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bzba-following" title="%s"><time>%s</time><span class="bzba-following-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bzba_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bzba_time((int) $m['ts'])),
            bzba_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bzba_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bzba_card('Sắp diễn ra', '<ul class="bzba-upcomings">' . $rows . '</ul>', bzba_url('fixtures'), 'Lịch');
endif;

if (!empty($bzba_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bzba_featured as $lid => $l) {
        $has = !empty($bzba_side['tables'][$lid]);
        $panel_id = 'bzba-wing-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bzba_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bzba_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bzba_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bzba_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bzba-module bzba-wing-bxh"><header class="bzba-module-toprow"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bzba-module-core"><div data-tabs><div class="bzba-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

