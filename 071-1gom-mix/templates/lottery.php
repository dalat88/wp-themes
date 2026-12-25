<?php
defined('ABSPATH') || exit;
$ctx = gomx_ctx();
$data = $ctx['data'];
$page = $data['page'];
$game = isset($data['game']) ? gomx_lot_vl_games()[$data['game']] : null;
get_header();

$crumbs = array(array('Xổ số', gomx_url('lottery')));
if ($page === 'hub') {
    $crumbs = array(array('Xổ số'));
} elseif ($page === 'vietlott') {
    $crumbs[] = array('Vietlott');
} elseif ($page === 'vlgame') {
    $crumbs[] = array('Vietlott', gomx_lot_vl_url());
    $crumbs[] = array($game['name']);
} elseif ($page === 'vlky') {
    $crumbs[] = array('Vietlott', gomx_lot_vl_url());
    $crumbs[] = array($game['name'], gomx_lot_vl_url($data['game']));
    $crumbs[] = array('Kỳ ' . $data['draw']['ky']);
} elseif ($page === 'province') {
    $region = gomx_lot_province($data['target'])['region'];
    $crumbs[] = array(gomx_lottery_name($region), gomx_lottery_url($region));
    $crumbs[] = array(gomx_lottery_name($data['target']));
} elseif ($data['dated']) {
    $crumbs[] = array(gomx_lottery_name($data['target']), gomx_lottery_url($data['target']));
    $crumbs[] = array(gomx_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'));
} else {
    $crumbs[] = array(gomx_lottery_name($data['target']));
}
$lead = match ($page) {
    'hub' => gomx_seo_text('lottery', 'short'),
    'vietlott' => 'Đủ 7 sản phẩm: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18.',
    'vlgame' => $game['note'] . '. ' . gomx_lot_vl_schedule($data['game']) . '.',
    'vlky' => gomx_date_label($data['draw']['d']) . '. ' . $game['note'] . '.',
    'province' => 'Mở thưởng ' . $data['days'] . ' hằng tuần, lúc ' . gomx_lot_regions()[$region]['start'] . '.',
    default => gomx_date_label($data['day']) . ', mở thưởng từ ' . gomx_lot_regions()[$data['target']]['start'] . '.',
};
$heading = match (true) {
    $page === 'hub' => 'Xổ số hôm nay',
    $page === 'vietlott' => 'Vietlott',
    $page === 'vlgame' => 'Kết quả ' . $game['name'],
    $page === 'vlky' => $game['name'] . ' kỳ ' . $data['draw']['ky'],
    !empty($data['dated']) => 'Xổ số ' . gomx_lottery_name($data['target']) . ' ngày ' . gomx_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'),
    default => 'Xổ số ' . gomx_lottery_name($data['target']),
};
?>
<div class="gomx-casing">
    <?php echo gomx_page_top($crumbs, $heading, $lead); ?>
    <div class="gomx-gridbox">
        <div class="gomx-flow">
            <nav class="gomx-tabbox gomx-by-links" aria-label="Chọn miền">
                <?php foreach (array_merge(array_keys(gomx_lot_regions()), array('vietlott')) as $key) :
                    $on = $key === (in_array($page, array('vietlott', 'vlgame', 'vlky'), true) ? 'vietlott' : ($data['target'] ?? '')); ?>
                    <a href="<?php echo esc_url(gomx_lottery_url($key)); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html($key === 'vietlott' ? 'Vietlott' : gomx_lottery_name($key)); ?></a>
                <?php endforeach; ?>
            </nav>
            <?php
            if ($page === 'hub') {
                echo '<div class="gomx-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gomx_lot_card($draw, $draw['region'] === 'mb');
                }
                foreach (array_keys(gomx_lot_vietlott_games()) as $key) {
                    $newest = gomx_lot_vl_draws($key, 1)[0] ?? null;
                    echo $newest ? gomx_lot_vl_card($newest) : '';
                }
                echo '</div>';
                echo $data['draws'] ? '' : gomx_empty('Chưa tải được kết quả xổ số. Bạn thử lại sau ít phút.');
                echo gomx_card('Xem theo tỉnh', gomx_lot_provinces_nav());
                echo gomx_intro('lottery');
            } elseif ($page === 'vietlott') {
                echo gomx_lot_vl_nav('');
                echo '<div class="gomx-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gomx_lot_vl_card($draw);
                }
                echo '</div>';
                echo $data['draws'] ? '' : gomx_empty('Chưa tải được kết quả Vietlott. Bạn thử lại sau ít phút.');
                $rows = '';
                foreach (gomx_lot_vl_games() as $key => $g) {
                    $rows .= '<li><a href="' . esc_url(gomx_lot_vl_url($key)) . '">' . esc_html($g['name']) . '</a><span>' . esc_html(gomx_lot_vl_schedule($key)) . '</span><b>' . esc_html($g['note']) . '</b></li>';
                }
                echo gomx_card('Lịch mở thưởng Vietlott', '<ol class="gomx-lot-past gomx-by-vl">' . $rows . '</ol>');
            } elseif ($page === 'vlgame') {
                echo gomx_lot_vl_nav($data['game']);
                echo gomx_lot_vl_card($data['draw'], true);
                echo $data['past'] ? gomx_card($game['name'] . ': các kỳ trước', gomx_lot_vl_past($data['past'])) : '';
            } elseif ($page === 'vlky') {
                echo gomx_lot_vl_turns($data);
                echo gomx_lot_vl_card($data['draw'], true);
            } elseif ($page === 'province') {
                foreach ($data['draws'] as $i => $draw) {
                    echo '<section class="gomx-sheet gomx-lot"><header class="gomx-sheet-capline"><h2>' . esc_html(gomx_lot_province($data['target'])['code']) . ' <small>' . esc_html(gomx_date_label($draw['d'])) . '</small></h2>'
                        . '<a href="' . esc_url(gomx_lottery_url($region, $draw['d'])) . '">Cả ' . esc_html(gomx_lottery_name($region)) . '</a></header><div class="gomx-lot-inner">' . gomx_lot_table($draw) . ($i === 0 ? gomx_lot_heads($draw) : '') . '</div></section>';
                }
                echo gomx_card('Tỉnh khác', gomx_lot_provinces_nav());
            } else {
                echo gomx_lot_days($data['target'], $data['day']);
                echo $data['draw'] ? gomx_lot_card($data['draw'], true) : gomx_card(gomx_date_label($data['day']), gomx_empty('Hôm nay chưa quay. Kết quả hiện ở đây từ ' . gomx_lot_regions()[$data['target']]['start'] . '.'));
                if (!$data['dated']) {
                    foreach (array_slice(gomx_lot_region_draws($data['target'], 5), 1, 2) as $draw) {
                        echo gomx_lot_card($draw);
                    }
                }
            }
            ?>
        </div>
        <aside class="gomx-pillar"><?php echo gomx_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
