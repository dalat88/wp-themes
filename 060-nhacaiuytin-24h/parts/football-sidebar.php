<?php
defined('ABSPATH') || exit;
$nch_side = nch_sidebar();
$nch_featured = (array) apply_filters('nch_side_leagues', nch_featured());
$nch_next = array_filter($nch_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($nch_next) :
    $rows = '';
    foreach (array_slice($nch_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="nch-ahead" title="%s"><time>%s</time><span class="nch-ahead-clubs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($nch_side['names'][(int) $m['lid']] ?? '')),
            esc_html(nch_time((int) $m['ts'])),
            nch_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            nch_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo nch_card('Sắp diễn ra', '<ul class="nch-laterset">' . $rows . '</ul>', nch_url('fixtures'), 'Lịch');
endif;

if (!empty($nch_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($nch_featured as $lid => $l) {
        $has = !empty($nch_side['tables'][$lid]);
        $panel_id = 'nch-lateral-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . nch_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', nch_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($nch_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            nch_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="nch-sheet nch-lateral-bxh"><header class="nch-sheet-lintel"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="nch-sheet-core"><div data-tabs><div class="nch-insignias" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

