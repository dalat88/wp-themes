<?php
defined('ABSPATH') || exit;
$bdbh_side = bdbh_sidebar();
$bdbh_featured = (array) apply_filters('bdbh_side_leagues', bdbh_featured());
$bdbh_next = array_filter($bdbh_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bdbh_next) :
    $rows = '';
    foreach (array_slice($bdbh_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bdbh-upcoming" title="%s"><time>%s</time><span class="bdbh-upcoming-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bdbh_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bdbh_time((int) $m['ts'])),
            bdbh_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bdbh_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bdbh_card('Sắp diễn ra', '<ul class="bdbh-laterset">' . $rows . '</ul>', bdbh_url('fixtures'), 'Lịch');
endif;

if (!empty($bdbh_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bdbh_featured as $lid => $l) {
        $has = !empty($bdbh_side['tables'][$lid]);
        $panel_id = 'bdbh-lateral-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bdbh_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bdbh_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bdbh_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bdbh_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bdbh-section bdbh-lateral-bxh"><header class="bdbh-section-crown"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bdbh-section-core"><div data-tabs><div class="bdbh-badges" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

