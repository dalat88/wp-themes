<?php
defined('ABSPATH') || exit;
$knah_side = knah_sidebar();
$knah_featured = (array) apply_filters('knah_side_leagues', knah_featured());
$knah_next = array_filter($knah_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($knah_next) :
    $rows = '';
    foreach (array_slice($knah_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="knah-following" title="%s"><time>%s</time><span class="knah-following-rivals"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($knah_side['names'][(int) $m['lid']] ?? '')),
            esc_html(knah_time((int) $m['ts'])),
            knah_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            knah_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo knah_card('Sắp diễn ra', '<ul class="knah-comings">' . $rows . '</ul>', knah_url('fixtures'), 'Lịch');
endif;

if (!empty($knah_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($knah_featured as $lid => $l) {
        $has = !empty($knah_side['tables'][$lid]);
        $panel_id = 'knah-flank-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . knah_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', knah_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($knah_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            knah_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="knah-shelf knah-flank-bxh"><header class="knah-shelf-frontline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="knah-shelf-inner"><div data-tabs><div class="knah-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

