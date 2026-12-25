<?php
defined('ABSPATH') || exit;
$bznh_side = bznh_sidebar();
$bznh_featured = (array) apply_filters('bznh_side_leagues', bznh_featured());
$bznh_next = array_filter($bznh_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($bznh_next) :
    $rows = '';
    foreach (array_slice($bznh_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="bznh-following" title="%s"><time>%s</time><span class="bznh-following-rivals"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($bznh_side['names'][(int) $m['lid']] ?? '')),
            esc_html(bznh_time((int) $m['ts'])),
            bznh_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            bznh_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo bznh_card('Sắp diễn ra', '<ul class="bznh-laterset">' . $rows . '</ul>', bznh_url('fixtures'), 'Lịch');
endif;

if (!empty($bznh_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($bznh_featured as $lid => $l) {
        $has = !empty($bznh_side['tables'][$lid]);
        $panel_id = 'bznh-beside-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . bznh_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', bznh_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($bznh_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            bznh_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="bznh-section bznh-beside-bxh"><header class="bznh-section-topline"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="bznh-section-content"><div data-tabs><div class="bznh-coats" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

