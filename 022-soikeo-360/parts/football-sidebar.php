<?php
defined('ABSPATH') || exit;
$skts_side = skts_sidebar();
$skts_featured = (array) apply_filters('skts_side_leagues', skts_featured());
$skts_next = array_filter($skts_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($skts_next) :
    $rows = '';
    foreach (array_slice($skts_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="skts-later" title="%s"><time>%s</time><span class="skts-later-pairs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($skts_side['names'][(int) $m['lid']] ?? '')),
            esc_html(skts_time((int) $m['ts'])),
            skts_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            skts_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo skts_card('Sắp diễn ra', '<ul class="skts-laterset">' . $rows . '</ul>', skts_url('fixtures'), 'Lịch');
endif;

if (!empty($skts_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($skts_featured as $lid => $l) {
        $has = !empty($skts_side['tables'][$lid]);
        $panel_id = 'skts-wing-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . skts_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', skts_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($skts_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            skts_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="skts-slab skts-wing-bxh"><header class="skts-slab-frontline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="skts-slab-content"><div data-tabs><div class="skts-shields" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

