<?php
defined('ABSPATH') || exit;
$utli_side = utli_sidebar();
$utli_featured = (array) apply_filters('utli_side_leagues', utli_featured());
$utli_next = array_filter($utli_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($utli_next) :
    $rows = '';
    foreach (array_slice($utli_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="utli-later" title="%s"><time>%s</time><span class="utli-later-clubs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($utli_side['names'][(int) $m['lid']] ?? '')),
            esc_html(utli_time((int) $m['ts'])),
            utli_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            utli_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo utli_card('Sắp diễn ra', '<ul class="utli-aheadset">' . $rows . '</ul>', utli_url('fixtures'), 'Lịch');
endif;

if (!empty($utli_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($utli_featured as $lid => $l) {
        $has = !empty($utli_side['tables'][$lid]);
        $panel_id = 'utli-beside-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . utli_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', utli_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($utli_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            utli_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="utli-slab utli-beside-bxh"><header class="utli-slab-frontline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="utli-slab-core"><div data-tabs><div class="utli-shields" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

