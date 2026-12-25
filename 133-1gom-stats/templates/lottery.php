<?php
defined('ABSPATH') || exit;
$ctx = gost_ctx();
$data = $ctx['data'];
$page = $data['page'];
$game = isset($data['game']) ? gost_lot_vl_games()[$data['game']] : null;
get_header();

$crumbs = array(array('Xổ số', gost_url('lottery')));
if ($page === 'hub') {
    $crumbs = array(array('Xổ số'));
} elseif ($page === 'vietlott') {
    $crumbs[] = array('Vietlott');
} elseif ($page === 'vlgame') {
    $crumbs[] = array('Vietlott', gost_lot_vl_url());
    $crumbs[] = array($game['name']);
} elseif ($page === 'vlky') {
    $crumbs[] = array('Vietlott', gost_lot_vl_url());
    $crumbs[] = array($game['name'], gost_lot_vl_url($data['game']));
    $crumbs[] = array('Kỳ ' . $data['draw']['ky']);
} elseif ($page === 'province') {
    $region = gost_lot_province($data['target'])['region'];
    $crumbs[] = array(gost_lottery_name($region), gost_lottery_url($region));
    $crumbs[] = array(gost_lottery_name($data['target']));
} elseif ($data['dated']) {
    $crumbs[] = array(gost_lottery_name($data['target']), gost_lottery_url($data['target']));
    $crumbs[] = array(gost_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'));
} else {
    $crumbs[] = array(gost_lottery_name($data['target']));
}
$lead = match ($page) {
    'hub' => gost_seo_text('lottery', 'short'),
    'vietlott' => 'Đủ 7 sản phẩm: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18.',
    'vlgame' => $game['note'] . '. ' . gost_lot_vl_schedule($data['game']) . '.',
    'vlky' => gost_date_label($data['draw']['d']) . '. ' . $game['note'] . '.',
    'province' => 'Mở thưởng ' . $data['days'] . ' hằng tuần, lúc ' . gost_lot_regions()[$region]['start'] . '.',
    default => gost_date_label($data['day']) . ', mở thưởng từ ' . gost_lot_regions()[$data['target']]['start'] . '.',
};
$heading = match (true) {
    $page === 'hub' => 'Xổ số hôm nay',
    $page === 'vietlott' => 'Vietlott',
    $page === 'vlgame' => 'Kết quả ' . $game['name'],
    $page === 'vlky' => $game['name'] . ' kỳ ' . $data['draw']['ky'],
    !empty($data['dated']) => 'Xổ số ' . gost_lottery_name($data['target']) . ' ngày ' . gost_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'),
    default => 'Xổ số ' . gost_lottery_name($data['target']),
};
?>
<div class="gost-outer">
    <?php echo gost_page_top($crumbs, $heading, $lead); ?>
    <div class="gost-matrix">
        <div class="gost-listfeed">
            <nav class="gost-tablist gost-may-links" aria-label="Chọn miền">
                <?php foreach (array_merge(array_keys(gost_lot_regions()), array('vietlott')) as $key) :
                    $on = $key === (in_array($page, array('vietlott', 'vlgame', 'vlky'), true) ? 'vietlott' : ($data['target'] ?? '')); ?>
                    <a href="<?php echo esc_url(gost_lottery_url($key)); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html($key === 'vietlott' ? 'Vietlott' : gost_lottery_name($key)); ?></a>
                <?php endforeach; ?>
            </nav>
            <?php
            if ($page === 'hub') {
                echo '<div class="gost-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gost_lot_card($draw, $draw['region'] === 'mb');
                }
                foreach (array_keys(gost_lot_vietlott_games()) as $key) {
                    $newest = gost_lot_vl_draws($key, 1)[0] ?? null;
                    echo $newest ? gost_lot_vl_card($newest) : '';
                }
                echo '</div>';
                echo $data['draws'] ? '' : gost_empty('Chưa tải được kết quả xổ số. Bạn thử lại sau ít phút.');
                echo gost_card('Xem theo tỉnh', gost_lot_provinces_nav());
                echo gost_intro('lottery');
            } elseif ($page === 'vietlott') {
                echo gost_lot_vl_nav('');
                echo '<div class="gost-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gost_lot_vl_card($draw);
                }
                echo '</div>';
                echo $data['draws'] ? '' : gost_empty('Chưa tải được kết quả Vietlott. Bạn thử lại sau ít phút.');
                $rows = '';
                foreach (gost_lot_vl_games() as $key => $g) {
                    $rows .= '<li><a href="' . esc_url(gost_lot_vl_url($key)) . '">' . esc_html($g['name']) . '</a><span>' . esc_html(gost_lot_vl_schedule($key)) . '</span><b>' . esc_html($g['note']) . '</b></li>';
                }
                echo gost_card('Lịch mở thưởng Vietlott', '<ol class="gost-lot-past gost-may-vl">' . $rows . '</ol>');
            } elseif ($page === 'vlgame') {
                echo gost_lot_vl_nav($data['game']);
                echo gost_lot_vl_card($data['draw'], true);
                echo $data['past'] ? gost_card($game['name'] . ': các kỳ trước', gost_lot_vl_past($data['past'])) : '';
            } elseif ($page === 'vlky') {
                echo gost_lot_vl_turns($data);
                echo gost_lot_vl_card($data['draw'], true);
            } elseif ($page === 'province') {
                foreach ($data['draws'] as $i => $draw) {
                    echo '<section class="gost-unit gost-lot"><header class="gost-unit-capline"><h2>' . esc_html(gost_lot_province($data['target'])['code']) . ' <small>' . esc_html(gost_date_label($draw['d'])) . '</small></h2>'
                        . '<a href="' . esc_url(gost_lottery_url($region, $draw['d'])) . '">Cả ' . esc_html(gost_lottery_name($region)) . '</a></header><div class="gost-lot-core">' . gost_lot_table($draw) . ($i === 0 ? gost_lot_heads($draw) : '') . '</div></section>';
                }
                echo gost_card('Tỉnh khác', gost_lot_provinces_nav());
            } else {
                echo gost_lot_days($data['target'], $data['day']);
                echo $data['draw'] ? gost_lot_card($data['draw'], true) : gost_card(gost_date_label($data['day']), gost_empty('Hôm nay chưa quay. Kết quả hiện ở đây từ ' . gost_lot_regions()[$data['target']]['start'] . '.'));
                if (!$data['dated']) {
                    foreach (array_slice(gost_lot_region_draws($data['target'], 5), 1, 2) as $draw) {
                        echo gost_lot_card($draw);
                    }
                }
            }
            ?>
        </div>
        <aside class="gost-vertical"><?php echo gost_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
