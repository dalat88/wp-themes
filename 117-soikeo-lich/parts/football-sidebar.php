<?php
defined('ABSPATH') || exit;
$skli_side = skli_sidebar();
$skli_featured = (array) apply_filters('skli_side_leagues', skli_featured());
$skli_next = array_filter($skli_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($skli_next) :
    $rows = '';
    foreach (array_slice($skli_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="skli-nextup" title="%s"><time>%s</time><span class="skli-nextup-clubs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($skli_side['names'][(int) $m['lid']] ?? '')),
            esc_html(skli_time((int) $m['ts'])),
            skli_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            skli_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo skli_card('Sắp diễn ra', '<ul class="skli-futures">' . $rows . '</ul>', skli_url('fixtures'), 'Lịch');
endif;

if (!empty($skli_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($skli_featured as $lid => $l) {
        $has = !empty($skli_side['tables'][$lid]);
        $panel_id = 'skli-sidepart-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . skli_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', skli_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($skli_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            skli_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="skli-tray skli-sidepart-bxh"><header class="skli-tray-header"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="skli-tray-core"><div data-tabs><div class="skli-badges" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

