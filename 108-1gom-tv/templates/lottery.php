<?php
defined('ABSPATH') || exit;
$ctx = gotv_ctx();
$data = $ctx['data'];
$page = $data['page'];
$game = isset($data['game']) ? gotv_lot_vl_games()[$data['game']] : null;
get_header();

$crumbs = array(array('Xổ số', gotv_url('lottery')));
if ($page === 'hub') {
    $crumbs = array(array('Xổ số'));
} elseif ($page === 'vietlott') {
    $crumbs[] = array('Vietlott');
} elseif ($page === 'vlgame') {
    $crumbs[] = array('Vietlott', gotv_lot_vl_url());
    $crumbs[] = array($game['name']);
} elseif ($page === 'vlky') {
    $crumbs[] = array('Vietlott', gotv_lot_vl_url());
    $crumbs[] = array($game['name'], gotv_lot_vl_url($data['game']));
    $crumbs[] = array('Kỳ ' . $data['draw']['ky']);
} elseif ($page === 'province') {
    $region = gotv_lot_province($data['target'])['region'];
    $crumbs[] = array(gotv_lottery_name($region), gotv_lottery_url($region));
    $crumbs[] = array(gotv_lottery_name($data['target']));
} elseif ($data['dated']) {
    $crumbs[] = array(gotv_lottery_name($data['target']), gotv_lottery_url($data['target']));
    $crumbs[] = array(gotv_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'));
} else {
    $crumbs[] = array(gotv_lottery_name($data['target']));
}
$lead = match ($page) {
    'hub' => gotv_seo_text('lottery', 'short'),
    'vietlott' => 'Đủ 7 sản phẩm: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18.',
    'vlgame' => $game['note'] . '. ' . gotv_lot_vl_schedule($data['game']) . '.',
    'vlky' => gotv_date_label($data['draw']['d']) . '. ' . $game['note'] . '.',
    'province' => 'Mở thưởng ' . $data['days'] . ' hằng tuần, lúc ' . gotv_lot_regions()[$region]['start'] . '.',
    default => gotv_date_label($data['day']) . ', mở thưởng từ ' . gotv_lot_regions()[$data['target']]['start'] . '.',
};
$heading = match (true) {
    $page === 'hub' => 'Xổ số hôm nay',
    $page === 'vietlott' => 'Vietlott',
    $page === 'vlgame' => 'Kết quả ' . $game['name'],
    $page === 'vlky' => $game['name'] . ' kỳ ' . $data['draw']['ky'],
    !empty($data['dated']) => 'Xổ số ' . gotv_lottery_name($data['target']) . ' ngày ' . gotv_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'),
    default => 'Xổ số ' . gotv_lottery_name($data['target']),
};
?>
<div class="gotv-container">
    <?php echo gotv_page_top($crumbs, $heading, $lead); ?>
    <div class="gotv-mosaic">
        <div class="gotv-listfeed">
            <nav class="gotv-tabholder gotv-as-links" aria-label="Chọn miền">
                <?php foreach (array_merge(array_keys(gotv_lot_regions()), array('vietlott')) as $key) :
                    $on = $key === (in_array($page, array('vietlott', 'vlgame', 'vlky'), true) ? 'vietlott' : ($data['target'] ?? '')); ?>
                    <a href="<?php echo esc_url(gotv_lottery_url($key)); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html($key === 'vietlott' ? 'Vietlott' : gotv_lottery_name($key)); ?></a>
                <?php endforeach; ?>
            </nav>
            <?php
            if ($page === 'hub') {
                echo '<div class="gotv-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gotv_lot_card($draw, $draw['region'] === 'mb');
                }
                foreach (array_keys(gotv_lot_vietlott_games()) as $key) {
                    $newest = gotv_lot_vl_draws($key, 1)[0] ?? null;
                    echo $newest ? gotv_lot_vl_card($newest) : '';
                }
                echo '</div>';
                echo $data['draws'] ? '' : gotv_empty('Chưa tải được kết quả xổ số. Bạn thử lại sau ít phút.');
                echo gotv_card('Xem theo tỉnh', gotv_lot_provinces_nav());
                echo gotv_intro('lottery');
            } elseif ($page === 'vietlott') {
                echo gotv_lot_vl_nav('');
                echo '<div class="gotv-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gotv_lot_vl_card($draw);
                }
                echo '</div>';
                echo $data['draws'] ? '' : gotv_empty('Chưa tải được kết quả Vietlott. Bạn thử lại sau ít phút.');
                $rows = '';
                foreach (gotv_lot_vl_games() as $key => $g) {
                    $rows .= '<li><a href="' . esc_url(gotv_lot_vl_url($key)) . '">' . esc_html($g['name']) . '</a><span>' . esc_html(gotv_lot_vl_schedule($key)) . '</span><b>' . esc_html($g['note']) . '</b></li>';
                }
                echo gotv_card('Lịch mở thưởng Vietlott', '<ol class="gotv-lot-past gotv-as-vl">' . $rows . '</ol>');
            } elseif ($page === 'vlgame') {
                echo gotv_lot_vl_nav($data['game']);
                echo gotv_lot_vl_card($data['draw'], true);
                echo $data['past'] ? gotv_card($game['name'] . ': các kỳ trước', gotv_lot_vl_past($data['past'])) : '';
            } elseif ($page === 'vlky') {
                echo gotv_lot_vl_turns($data);
                echo gotv_lot_vl_card($data['draw'], true);
            } elseif ($page === 'province') {
                foreach ($data['draws'] as $i => $draw) {
                    echo '<section class="gotv-bay gotv-lot"><header class="gotv-bay-crown"><h2>' . esc_html(gotv_lot_province($data['target'])['code']) . ' <small>' . esc_html(gotv_date_label($draw['d'])) . '</small></h2>'
                        . '<a href="' . esc_url(gotv_lottery_url($region, $draw['d'])) . '">Cả ' . esc_html(gotv_lottery_name($region)) . '</a></header><div class="gotv-lot-inner">' . gotv_lot_table($draw) . ($i === 0 ? gotv_lot_heads($draw) : '') . '</div></section>';
                }
                echo gotv_card('Tỉnh khác', gotv_lot_provinces_nav());
            } else {
                echo gotv_lot_days($data['target'], $data['day']);
                echo $data['draw'] ? gotv_lot_card($data['draw'], true) : gotv_card(gotv_date_label($data['day']), gotv_empty('Hôm nay chưa quay. Kết quả hiện ở đây từ ' . gotv_lot_regions()[$data['target']]['start'] . '.'));
                if (!$data['dated']) {
                    foreach (array_slice(gotv_lot_region_draws($data['target'], 5), 1, 2) as $draw) {
                        echo gotv_lot_card($draw);
                    }
                }
            }
            ?>
        </div>
        <aside class="gotv-stackcol"><?php echo gotv_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
