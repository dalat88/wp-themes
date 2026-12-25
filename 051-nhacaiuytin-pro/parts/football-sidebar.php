<?php
defined('ABSPATH') || exit;
$ncp_side = ncp_sidebar();
$ncp_featured = (array) apply_filters('ncp_side_leagues', ncp_featured());
$ncp_next = array_filter($ncp_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($ncp_next) :
    $rows = '';
    foreach (array_slice($ncp_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="ncp-following" title="%s"><time>%s</time><span class="ncp-following-opponents"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($ncp_side['names'][(int) $m['lid']] ?? '')),
            esc_html(ncp_time((int) $m['ts'])),
            ncp_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            ncp_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo ncp_card('Sắp diễn ra', '<ul class="ncp-laterset">' . $rows . '</ul>', ncp_url('fixtures'), 'Lịch');
endif;

if (!empty($ncp_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($ncp_featured as $lid => $l) {
        $has = !empty($ncp_side['tables'][$lid]);
        $panel_id = 'ncp-lateral-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . ncp_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', ncp_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($ncp_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            ncp_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="ncp-pane ncp-lateral-bxh"><header class="ncp-pane-lintel"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="ncp-pane-inner"><div data-tabs><div class="ncp-insignias" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

