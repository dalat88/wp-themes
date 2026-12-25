<?php
defined('ABSPATH') || exit;
$bdli_side = bdli_sidebar();
$bdli_featured = (array) apply_filters('bdli_side_leagues', bdli_featured());
$bdli_next = array_filter($bdli_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bdli_next) :
    $rows = '';
    foreach (array_slice($bdli_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bdli-ahead" title="%s"><time>%s</time><span class="bdli-ahead-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bdli_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bdli_time((int) $m['ts'])),
            bdli_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bdli_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bdli_card('Sắp diễn ra', '<ul class="bdli-aheadset">' . $rows . '</ul>', bdli_url('fixtures'), 'Lịch');
endif;

if (!empty($bdli_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bdli_featured as $lid => $l) {
        $has = !empty($bdli_side['tables'][$lid]);
        $panel_id = 'bdli-wing-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bdli_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bdli_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bdli_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bdli_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bdli-sheet bdli-wing-bxh"><header class="bdli-sheet-masthead"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bdli-sheet-content"><div data-tabs><div class="bdli-insignias" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

