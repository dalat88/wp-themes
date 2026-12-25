<?php
defined('ABSPATH') || exit;
$ctx = gml_ctx();
$data = $ctx['data'];
$page = $data['page'];
$game = isset($data['game']) ? gml_lot_vl_games()[$data['game']] : null;
get_header();

$crumbs = array(array('Xổ số', gml_url('lottery')));
if ($page === 'hub') {
    $crumbs = array(array('Xổ số'));
} elseif ($page === 'vietlott') {
    $crumbs[] = array('Vietlott');
} elseif ($page === 'vlgame') {
    $crumbs[] = array('Vietlott', gml_lot_vl_url());
    $crumbs[] = array($game['name']);
} elseif ($page === 'vlky') {
    $crumbs[] = array('Vietlott', gml_lot_vl_url());
    $crumbs[] = array($game['name'], gml_lot_vl_url($data['game']));
    $crumbs[] = array('Kỳ ' . $data['draw']['ky']);
} elseif ($page === 'province') {
    $region = gml_lot_province($data['target'])['region'];
    $crumbs[] = array(gml_lottery_name($region), gml_lottery_url($region));
    $crumbs[] = array(gml_lottery_name($data['target']));
} elseif ($data['dated']) {
    $crumbs[] = array(gml_lottery_name($data['target']), gml_lottery_url($data['target']));
    $crumbs[] = array(gml_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'));
} else {
    $crumbs[] = array(gml_lottery_name($data['target']));
}
$lead = match ($page) {
    'hub' => gml_seo_text('lottery', 'short'),
    'vietlott' => 'Đủ 7 sản phẩm: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18.',
    'vlgame' => $game['note'] . '. ' . gml_lot_vl_schedule($data['game']) . '.',
    'vlky' => gml_date_label($data['draw']['d']) . '. ' . $game['note'] . '.',
    'province' => 'Mở thưởng ' . $data['days'] . ' hằng tuần, lúc ' . gml_lot_regions()[$region]['start'] . '.',
    default => gml_date_label($data['day']) . ', mở thưởng từ ' . gml_lot_regions()[$data['target']]['start'] . '.',
};
$heading = match (true) {
    $page === 'hub' => 'Xổ số hôm nay',
    $page === 'vietlott' => 'Vietlott',
    $page === 'vlgame' => 'Kết quả ' . $game['name'],
    $page === 'vlky' => $game['name'] . ' kỳ ' . $data['draw']['ky'],
    !empty($data['dated']) => 'Xổ số ' . gml_lottery_name($data['target']) . ' ngày ' . gml_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'),
    default => 'Xổ số ' . gml_lottery_name($data['target']),
};
?>
<div class="gml-container">
    <?php echo gml_page_top($crumbs, $heading, $lead); ?>
    <div class="gml-matrix">
        <div class="gml-listfeed">
            <nav class="gml-tablist gml-at-links" aria-label="Chọn miền">
                <?php foreach (array_merge(array_keys(gml_lot_regions()), array('vietlott')) as $key) :
                    $on = $key === (in_array($page, array('vietlott', 'vlgame', 'vlky'), true) ? 'vietlott' : ($data['target'] ?? '')); ?>
                    <a href="<?php echo esc_url(gml_lottery_url($key)); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html($key === 'vietlott' ? 'Vietlott' : gml_lottery_name($key)); ?></a>
                <?php endforeach; ?>
            </nav>
            <?php
            if ($page === 'hub') {
                echo '<div class="gml-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gml_lot_card($draw, $draw['region'] === 'mb');
                }
                foreach (array_keys(gml_lot_vietlott_games()) as $key) {
                    $newest = gml_lot_vl_draws($key, 1)[0] ?? null;
                    echo $newest ? gml_lot_vl_card($newest) : '';
                }
                echo '</div>';
                echo $data['draws'] ? '' : gml_empty('Chưa tải được kết quả xổ số. Bạn thử lại sau ít phút.');
                echo gml_card('Xem theo tỉnh', gml_lot_provinces_nav());
                echo gml_intro('lottery');
            } elseif ($page === 'vietlott') {
                echo gml_lot_vl_nav('');
                echo '<div class="gml-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gml_lot_vl_card($draw);
                }
                echo '</div>';
                echo $data['draws'] ? '' : gml_empty('Chưa tải được kết quả Vietlott. Bạn thử lại sau ít phút.');
                $rows = '';
                foreach (gml_lot_vl_games() as $key => $g) {
                    $rows .= '<li><a href="' . esc_url(gml_lot_vl_url($key)) . '">' . esc_html($g['name']) . '</a><span>' . esc_html(gml_lot_vl_schedule($key)) . '</span><b>' . esc_html($g['note']) . '</b></li>';
                }
                echo gml_card('Lịch mở thưởng Vietlott', '<ol class="gml-lot-past gml-at-vl">' . $rows . '</ol>');
            } elseif ($page === 'vlgame') {
                echo gml_lot_vl_nav($data['game']);
                echo gml_lot_vl_card($data['draw'], true);
                echo $data['past'] ? gml_card($game['name'] . ': các kỳ trước', gml_lot_vl_past($data['past'])) : '';
            } elseif ($page === 'vlky') {
                echo gml_lot_vl_turns($data);
                echo gml_lot_vl_card($data['draw'], true);
            } elseif ($page === 'province') {
                foreach ($data['draws'] as $i => $draw) {
                    echo '<section class="gml-pane gml-lot"><header class="gml-pane-heading"><h2>' . esc_html(gml_lot_province($data['target'])['code']) . ' <small>' . esc_html(gml_date_label($draw['d'])) . '</small></h2>'
                        . '<a href="' . esc_url(gml_lottery_url($region, $draw['d'])) . '">Cả ' . esc_html(gml_lottery_name($region)) . '</a></header><div class="gml-lot-middle">' . gml_lot_table($draw) . ($i === 0 ? gml_lot_heads($draw) : '') . '</div></section>';
                }
                echo gml_card('Tỉnh khác', gml_lot_provinces_nav());
            } else {
                echo gml_lot_days($data['target'], $data['day']);
                echo $data['draw'] ? gml_lot_card($data['draw'], true) : gml_card(gml_date_label($data['day']), gml_empty('Hôm nay chưa quay. Kết quả hiện ở đây từ ' . gml_lot_regions()[$data['target']]['start'] . '.'));
                if (!$data['dated']) {
                    foreach (array_slice(gml_lot_region_draws($data['target'], 5), 1, 2) as $draw) {
                        echo gml_lot_card($draw);
                    }
                }
            }
            ?>
        </div>
        <aside class="gml-column"><?php echo gml_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
