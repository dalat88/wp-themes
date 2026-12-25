<?php
defined('ABSPATH') || exit;
$utdc_side = utdc_sidebar();
$utdc_featured = (array) apply_filters('utdc_side_leagues', utdc_featured());
$utdc_next = array_filter($utdc_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($utdc_next) :
    $rows = '';
    foreach (array_slice($utdc_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="utdc-ahead" title="%s"><time>%s</time><span class="utdc-ahead-opponents"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($utdc_side['names'][(int) $m['lid']] ?? '')),
            esc_html(utdc_time((int) $m['ts'])),
            utdc_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            utdc_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo utdc_card('Sắp diễn ra', '<ul class="utdc-aheadset">' . $rows . '</ul>', utdc_url('fixtures'), 'Lịch');
endif;

if (!empty($utdc_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($utdc_featured as $lid => $l) {
        $has = !empty($utdc_side['tables'][$lid]);
        $panel_id = 'utdc-edge-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . utdc_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', utdc_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($utdc_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            utdc_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="utdc-module utdc-edge-bxh"><header class="utdc-module-caption"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="utdc-module-middle"><div data-tabs><div class="utdc-insignias" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

