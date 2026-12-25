<?php
defined('ABSPATH') || exit;
$kzlu_side = kzlu_sidebar();
$kzlu_featured = (array) apply_filters('kzlu_side_leagues', kzlu_featured());
$kzlu_next = array_filter($kzlu_side['upcoming'] ?? array(), fn ($m) => (int) $m['ts'] > time());

if ($kzlu_next) :
    $rows = '';
    foreach (array_slice($kzlu_next, 0, 10) as $m) {
        $rows .= sprintf(
            '<li class="kzlu-later" title="%s"><time>%s</time><span class="kzlu-later-pairs"><span>%s%s</span><span>%s%s</span></span></li>',
            esc_attr((string) ($kzlu_side['names'][(int) $m['lid']] ?? '')),
            esc_html(kzlu_time((int) $m['ts'])),
            kzlu_img('teams', $m['hl'], 'Logo ' . $m['h'], 16),
            esc_html($m['h']),
            kzlu_img('teams', $m['al'], 'Logo ' . $m['a'], 16),
            esc_html($m['a'])
        );
    }
    echo kzlu_card('Sắp diễn ra', '<ul class="kzlu-aheadset">' . $rows . '</ul>', kzlu_url('fixtures'), 'Lịch');
endif;

if (!empty($kzlu_side['tables'])) :
    $tabs = '';
    $panels = '';
    $first = true;
    $first_name = '';
    foreach ($kzlu_featured as $lid => $l) {
        $has = !empty($kzlu_side['tables'][$lid]);
        $panel_id = 'kzlu-wing-bxh-' . $lid;
        if (!$has) {
            $tabs .= '<button type="button" role="tab" disabled aria-disabled="true" title="' . esc_attr($l['name'] . ' — chưa có BXH') . '">' . kzlu_img('leagues', $lid, $l['name'], 22) . '</button>';
            continue;
        }
        $tabs .= sprintf('<button type="button" role="tab" id="%1$s-tab" aria-controls="%1$s" aria-selected="%2$s" title="%3$s"%4$s>%5$s</button>', $panel_id, $first ? 'true' : 'false', esc_attr($l['name']), $first ? '' : ' tabindex="-1"', kzlu_img('leagues', $lid, $l['name'], 22));
        $table = array_map(fn ($r) => array(
            'rk' => $r['rk'], 'pl' => $r['pl'], 'gd' => $r['gd'], 'pts' => $r['pts'],
            'team' => array('id' => (int) $r['tid'], 'name' => $r['team'], 'logo' => $r['logo']),
        ), array_slice($kzlu_side['tables'][$lid], 0, 8));
        $panels .= sprintf(
            '<div role="tabpanel" id="%s" aria-labelledby="%1$s-tab"%s>%s</div>',
            $panel_id,
            $first ? '' : ' hidden',
            kzlu_table($table, array('compact' => true))
        );
        $first_name = $first_name ?: $l['name'];
        $first = false;
    }
    echo '<section class="kzlu-sheet kzlu-wing-bxh"><header class="kzlu-sheet-crown"><h2>Bảng xếp hạng <span data-side-league>' . esc_html($first_name) . '</span></h2></header>'
        . '<div class="kzlu-sheet-bulk"><div data-tabs><div class="kzlu-insignias" role="tablist" aria-label="Chọn giải">' . $tabs . '</div>' . $panels . '</div></div></section>';
endif;

