<?php
defined('ABSPATH') || exit;
$goli_side = goli_sidebar();
$goli_featured = (array) apply_filters('goli_side_leagues', goli_featured());
$goli_next = array_filter($goli_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($goli_next) :
    $rows = '';
    foreach (array_slice($goli_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="goli-later" title="%s"><time>%s</time><span class="goli-later-sides"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($goli_side['names'][(int) $m['lid']] ?? '')),
            esc_html(goli_time((int) $m['ts'])),
            goli_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            goli_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo goli_card('Sắp diễn ra', '<ul class="goli-aheadset">' . $rows . '</ul>', goli_url('fixtures'), 'Lịch');
endif;

if (!empty($goli_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($goli_featured as $lid => $l) {
        $has = !empty($goli_side['tables'][$lid]);
        $panel_id = 'goli-wing-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . goli_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', goli_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($goli_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            goli_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="goli-block goli-wing-bxh"><header class="goli-block-capline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="goli-block-content"><div data-tabs><div class="goli-clubmarks" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

