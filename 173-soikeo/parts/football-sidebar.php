<?php
defined('ABSPATH') || exit;
$skb_side = skb_sidebar();
$skb_featured = (array) apply_filters('skb_side_leagues', skb_featured());
$skb_next = array_filter($skb_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($skb_next) :
    $rows = '';
    foreach (array_slice($skb_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="skb-later" title="%s"><time>%s</time><span class="skb-later-squads"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($skb_side['names'][(int) $m['lid']] ?? '')),
            esc_html(skb_time((int) $m['ts'])),
            skb_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            skb_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo skb_card('Sắp diễn ra', '<ul class="skb-aheadset">' . $rows . '</ul>', skb_url('fixtures'), 'Lịch');
endif;

if (!empty($skb_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($skb_featured as $lid => $l) {
        $has = !empty($skb_side['tables'][$lid]);
        $panel_id = 'skb-flank-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . skb_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', skb_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($skb_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            skb_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="skb-slab skb-flank-bxh"><header class="skb-slab-heading"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="skb-slab-middle"><div data-tabs><div class="skb-shields" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

