<?php
defined('ABSPATH') || exit;
$ccb_side = ccb_sidebar();
$ccb_featured = (array) apply_filters('ccb_side_leagues', ccb_featured());
$ccb_next = array_filter($ccb_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($ccb_next) :
    $rows = '';
    foreach (array_slice($ccb_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="ccb-later" title="%s"><time>%s</time><span class="ccb-later-rivals"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($ccb_side['names'][(int) $m['lid']] ?? '')),
            esc_html(ccb_time((int) $m['ts'])),
            ccb_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            ccb_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo ccb_card('Sắp diễn ra', '<ul class="ccb-followers">' . $rows . '</ul>', ccb_url('fixtures'), 'Lịch');
endif;

if (!empty($ccb_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($ccb_featured as $lid => $l) {
        $has = !empty($ccb_side['tables'][$lid]);
        $panel_id = 'ccb-beside-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . ccb_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', ccb_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($ccb_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            ccb_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="ccb-pane ccb-beside-bxh"><header class="ccb-pane-lintel"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="ccb-pane-bulk"><div data-tabs><div class="ccb-coats" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

