<?php
defined('ABSPATH') || exit;
$kni_side = kni_sidebar();
$kni_featured = (array) apply_filters('kni_side_leagues', kni_featured());
$kni_next = array_filter($kni_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($kni_next) :
    $rows = '';
    foreach (array_slice($kni_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="kni-upcoming" title="%s"><time>%s</time><span class="kni-upcoming-pairs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($kni_side['names'][(int) $m['lid']] ?? '')),
            esc_html(kni_time((int) $m['ts'])),
            kni_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            kni_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo kni_card('Sắp diễn ra', '<ul class="kni-laterset">' . $rows . '</ul>', kni_url('fixtures'), 'Lịch');
endif;

if (!empty($kni_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($kni_featured as $lid => $l) {
        $has = !empty($kni_side['tables'][$lid]);
        $panel_id = 'kni-lateral-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . kni_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', kni_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($kni_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            kni_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="kni-pane kni-lateral-bxh"><header class="kni-pane-masthead"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="kni-pane-inner"><div data-tabs><div class="kni-insignias" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

