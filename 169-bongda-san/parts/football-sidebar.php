<?php
defined('ABSPATH') || exit;
$bzsa_side = bzsa_sidebar();
$bzsa_featured = (array) apply_filters('bzsa_side_leagues', bzsa_featured());
$bzsa_next = array_filter($bzsa_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bzsa_next) :
    $rows = '';
    foreach (array_slice($bzsa_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bzsa-after" title="%s"><time>%s</time><span class="bzsa-after-opponents"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bzsa_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bzsa_time((int) $m['ts'])),
            bzsa_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bzsa_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bzsa_card('Sắp diễn ra', '<ul class="bzsa-laterset">' . $rows . '</ul>', bzsa_url('fixtures'), 'Lịch');
endif;

if (!empty($bzsa_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bzsa_featured as $lid => $l) {
        $has = !empty($bzsa_side['tables'][$lid]);
        $panel_id = 'bzsa-wing-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bzsa_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bzsa_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bzsa_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bzsa_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bzsa-block bzsa-wing-bxh"><header class="bzsa-block-masthead"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bzsa-block-inner"><div data-tabs><div class="bzsa-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

