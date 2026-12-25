<?php
defined('ABSPATH') || exit;
$bdhh_side = bdhh_sidebar();
$bdhh_featured = (array) apply_filters('bdhh_side_leagues', bdhh_featured());
$bdhh_next = array_filter($bdhh_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bdhh_next) :
    $rows = '';
    foreach (array_slice($bdhh_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bdhh-after" title="%s"><time>%s</time><span class="bdhh-after-opponents"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bdhh_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bdhh_time((int) $m['ts'])),
            bdhh_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bdhh_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bdhh_card('Sắp diễn ra', '<ul class="bdhh-upcomings">' . $rows . '</ul>', bdhh_url('fixtures'), 'Lịch');
endif;

if (!empty($bdhh_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bdhh_featured as $lid => $l) {
        $has = !empty($bdhh_side['tables'][$lid]);
        $panel_id = 'bdhh-lateral-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bdhh_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bdhh_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bdhh_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bdhh_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bdhh-block bdhh-lateral-bxh"><header class="bdhh-block-upperbar"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bdhh-block-inner"><div data-tabs><div class="bdhh-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

