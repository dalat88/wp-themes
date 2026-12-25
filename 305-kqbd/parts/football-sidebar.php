<?php
defined('ABSPATH') || exit;
$kqb_side = kqb_sidebar();
$kqb_featured = (array) apply_filters('kqb_side_leagues', kqb_featured());
$kqb_next = array_filter($kqb_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($kqb_next) :
    $rows = '';
    foreach (array_slice($kqb_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="kqb-ahead" title="%s"><time>%s</time><span class="kqb-ahead-rivals"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($kqb_side['names'][(int) $m['lid']] ?? '')),
            esc_html(kqb_time((int) $m['ts'])),
            kqb_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            kqb_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo kqb_card('Sắp diễn ra', '<ul class="kqb-aheadset">' . $rows . '</ul>', kqb_url('fixtures'), 'Lịch');
endif;

if (!empty($kqb_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($kqb_featured as $lid => $l) {
        $has = !empty($kqb_side['tables'][$lid]);
        $panel_id = 'kqb-lateral-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . kqb_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', kqb_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($kqb_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            kqb_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="kqb-shelf kqb-lateral-bxh"><header class="kqb-shelf-masthead"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="kqb-shelf-content"><div data-tabs><div class="kqb-badges" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

