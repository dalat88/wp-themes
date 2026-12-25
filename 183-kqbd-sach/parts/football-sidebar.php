<?php
defined('ABSPATH') || exit;
$kzsa_side = kzsa_sidebar();
$kzsa_featured = (array) apply_filters('kzsa_side_leagues', kzsa_featured());
$kzsa_next = array_filter($kzsa_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($kzsa_next) :
    $rows = '';
    foreach (array_slice($kzsa_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="kzsa-ahead" title="%s"><time>%s</time><span class="kzsa-ahead-sides"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($kzsa_side['names'][(int) $m['lid']] ?? '')),
            esc_html(kzsa_time((int) $m['ts'])),
            kzsa_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            kzsa_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo kzsa_card('Sắp diễn ra', '<ul class="kzsa-comings">' . $rows . '</ul>', kzsa_url('fixtures'), 'Lịch');
endif;

if (!empty($kzsa_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($kzsa_featured as $lid => $l) {
        $has = !empty($kzsa_side['tables'][$lid]);
        $panel_id = 'kzsa-sidepart-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . kzsa_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', kzsa_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($kzsa_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            kzsa_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="kzsa-block kzsa-sidepart-bxh"><header class="kzsa-block-titlebar"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="kzsa-block-core"><div data-tabs><div class="kzsa-coats" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

