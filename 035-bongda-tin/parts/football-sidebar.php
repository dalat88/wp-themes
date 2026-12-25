<?php
defined('ABSPATH') || exit;
$bdtn_side = bdtn_sidebar();
$bdtn_featured = (array) apply_filters('bdtn_side_leagues', bdtn_featured());
$bdtn_next = array_filter($bdtn_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bdtn_next) :
    $rows = '';
    foreach (array_slice($bdtn_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bdtn-following" title="%s"><time>%s</time><span class="bdtn-following-sides"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bdtn_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bdtn_time((int) $m['ts'])),
            bdtn_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bdtn_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bdtn_card('Sắp diễn ra', '<ul class="bdtn-futures">' . $rows . '</ul>', bdtn_url('fixtures'), 'Lịch');
endif;

if (!empty($bdtn_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bdtn_featured as $lid => $l) {
        $has = !empty($bdtn_side['tables'][$lid]);
        $panel_id = 'bdtn-beside-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bdtn_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bdtn_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bdtn_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bdtn_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bdtn-frame bdtn-beside-bxh"><header class="bdtn-frame-frontline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bdtn-frame-core"><div data-tabs><div class="bdtn-coats" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

