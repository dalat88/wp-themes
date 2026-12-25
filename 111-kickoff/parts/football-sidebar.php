<?php
defined('ABSPATH') || exit;
$kf_side = kf_sidebar();
$kf_featured = (array) apply_filters('kf_side_leagues', kf_featured());
$kf_next = array_filter($kf_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($kf_next) :
    $rows = '';
    foreach (array_slice($kf_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="kf-nextup" title="%s"><time>%s</time><span class="kf-nextup-rivals"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($kf_side['names'][(int) $m['lid']] ?? '')),
            esc_html(kf_time((int) $m['ts'])),
            kf_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            kf_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo kf_card('Sắp diễn ra', '<ul class="kf-comings">' . $rows . '</ul>', kf_url('fixtures'), 'Lịch');
endif;

if (!empty($kf_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($kf_featured as $lid => $l) {
        $has = !empty($kf_side['tables'][$lid]);
        $panel_id = 'kf-edge-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . kf_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', kf_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($kf_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            kf_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="kf-container kf-edge-bxh"><header class="kf-container-masthead"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="kf-container-bulk"><div data-tabs><div class="kf-shields" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

