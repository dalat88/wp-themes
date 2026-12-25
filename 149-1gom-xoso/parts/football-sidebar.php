<?php
defined('ABSPATH') || exit;
$goxs_side = goxs_sidebar();
$goxs_featured = (array) apply_filters('goxs_side_leagues', goxs_featured());
$goxs_next = array_filter($goxs_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($goxs_next) :
    $rows = '';
    foreach (array_slice($goxs_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="goxs-ahead" title="%s"><time>%s</time><span class="goxs-ahead-pairs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($goxs_side['names'][(int) $m['lid']] ?? '')),
            esc_html(goxs_time((int) $m['ts'])),
            goxs_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            goxs_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo goxs_card('Sắp diễn ra', '<ul class="goxs-aheadset">' . $rows . '</ul>', goxs_url('fixtures'), 'Lịch');
endif;

if (!empty($goxs_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($goxs_featured as $lid => $l) {
        $has = !empty($goxs_side['tables'][$lid]);
        $panel_id = 'goxs-beside-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . goxs_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', goxs_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($goxs_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            goxs_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="goxs-slab goxs-beside-bxh"><header class="goxs-slab-masthead"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="goxs-slab-core"><div data-tabs><div class="goxs-badges" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

