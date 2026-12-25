<?php
defined('ABSPATH') || exit;
$ccp_side = ccp_sidebar();
$ccp_featured = (array) apply_filters('ccp_side_leagues', ccp_featured());
$ccp_next = array_filter($ccp_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($ccp_next) :
    $rows = '';
    foreach (array_slice($ccp_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="ccp-upcoming" title="%s"><time>%s</time><span class="ccp-upcoming-opponents"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($ccp_side['names'][(int) $m['lid']] ?? '')),
            esc_html(ccp_time((int) $m['ts'])),
            ccp_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            ccp_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo ccp_card('Sắp diễn ra', '<ul class="ccp-aheadset">' . $rows . '</ul>', ccp_url('fixtures'), 'Lịch');
endif;

if (!empty($ccp_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($ccp_featured as $lid => $l) {
        $has = !empty($ccp_side['tables'][$lid]);
        $panel_id = 'ccp-beside-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . ccp_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', ccp_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($ccp_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            ccp_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="ccp-section ccp-beside-bxh"><header class="ccp-section-lintel"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="ccp-section-content"><div data-tabs><div class="ccp-insignias" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

