<?php
defined('ABSPATH') || exit;
$kzhi_side = kzhi_sidebar();
$kzhi_featured = (array) apply_filters('kzhi_side_leagues', kzhi_featured());
$kzhi_next = array_filter($kzhi_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($kzhi_next) :
    $rows = '';
    foreach (array_slice($kzhi_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="kzhi-following" title="%s"><time>%s</time><span class="kzhi-following-sides"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($kzhi_side['names'][(int) $m['lid']] ?? '')),
            esc_html(kzhi_time((int) $m['ts'])),
            kzhi_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            kzhi_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo kzhi_card('Sắp diễn ra', '<ul class="kzhi-futures">' . $rows . '</ul>', kzhi_url('fixtures'), 'Lịch');
endif;

if (!empty($kzhi_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($kzhi_featured as $lid => $l) {
        $has = !empty($kzhi_side['tables'][$lid]);
        $panel_id = 'kzhi-edge-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . kzhi_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', kzhi_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($kzhi_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            kzhi_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="kzhi-pane kzhi-edge-bxh"><header class="kzhi-pane-lintel"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="kzhi-pane-core"><div data-tabs><div class="kzhi-shields" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

