<?php
defined('ABSPATH') || exit;
$knt_side = knt_sidebar();
$knt_featured = (array) apply_filters('knt_side_leagues', knt_featured());
$knt_next = array_filter($knt_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($knt_next) :
    $rows = '';
    foreach (array_slice($knt_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="knt-following" title="%s"><time>%s</time><span class="knt-following-pairs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($knt_side['names'][(int) $m['lid']] ?? '')),
            esc_html(knt_time((int) $m['ts'])),
            knt_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            knt_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo knt_card('Sắp diễn ra', '<ul class="knt-comings">' . $rows . '</ul>', knt_url('fixtures'), 'Lịch');
endif;

if (!empty($knt_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($knt_featured as $lid => $l) {
        $has = !empty($knt_side['tables'][$lid]);
        $panel_id = 'knt-beside-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . knt_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', knt_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($knt_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            knt_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="knt-bay knt-beside-bxh"><header class="knt-bay-masthead"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="knt-bay-core"><div data-tabs><div class="knt-clubmarks" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

