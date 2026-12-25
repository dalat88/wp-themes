<?php
defined('ABSPATH') || exit;
$utlv_side = utlv_sidebar();
$utlv_featured = (array) apply_filters('utlv_side_leagues', utlv_featured());
$utlv_next = array_filter($utlv_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($utlv_next) :
    $rows = '';
    foreach (array_slice($utlv_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="utlv-after" title="%s"><time>%s</time><span class="utlv-after-pairs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($utlv_side['names'][(int) $m['lid']] ?? '')),
            esc_html(utlv_time((int) $m['ts'])),
            utlv_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            utlv_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo utlv_card('Sắp diễn ra', '<ul class="utlv-aheadset">' . $rows . '</ul>', utlv_url('fixtures'), 'Lịch');
endif;

if (!empty($utlv_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($utlv_featured as $lid => $l) {
        $has = !empty($utlv_side['tables'][$lid]);
        $panel_id = 'utlv-edge-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . utlv_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', utlv_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($utlv_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            utlv_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="utlv-unit utlv-edge-bxh"><header class="utlv-unit-header"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="utlv-unit-core"><div data-tabs><div class="utlv-teamlogos" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

