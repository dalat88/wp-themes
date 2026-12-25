<?php
defined('ABSPATH') || exit;
$bzqg_side = bzqg_sidebar();
$bzqg_featured = (array) apply_filters('bzqg_side_leagues', bzqg_featured());
$bzqg_next = array_filter($bzqg_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bzqg_next) :
    $rows = '';
    foreach (array_slice($bzqg_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bzqg-following" title="%s"><time>%s</time><span class="bzqg-following-sides"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bzqg_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bzqg_time((int) $m['ts'])),
            bzqg_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bzqg_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bzqg_card('Sắp diễn ra', '<ul class="bzqg-followers">' . $rows . '</ul>', bzqg_url('fixtures'), 'Lịch');
endif;

if (!empty($bzqg_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bzqg_featured as $lid => $l) {
        $has = !empty($bzqg_side['tables'][$lid]);
        $panel_id = 'bzqg-sidepart-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bzqg_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bzqg_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bzqg_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bzqg_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bzqg-section bzqg-sidepart-bxh"><header class="bzqg-section-topline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bzqg-section-bulk"><div data-tabs><div class="bzqg-coats" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

