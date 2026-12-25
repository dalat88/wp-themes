<?php
defined('ABSPATH') || exit;
$ctx = gosc_ctx();
$data = $ctx['data'];
$page = $data['page'];
$game = isset($data['game']) ? gosc_lot_vl_games()[$data['game']] : null;
get_header();

$crumbs = array(array('Xổ số', gosc_url('lottery')));
if ($page === 'hub') {
    $crumbs = array(array('Xổ số'));
} elseif ($page === 'vietlott') {
    $crumbs[] = array('Vietlott');
} elseif ($page === 'vlgame') {
    $crumbs[] = array('Vietlott', gosc_lot_vl_url());
    $crumbs[] = array($game['name']);
} elseif ($page === 'vlky') {
    $crumbs[] = array('Vietlott', gosc_lot_vl_url());
    $crumbs[] = array($game['name'], gosc_lot_vl_url($data['game']));
    $crumbs[] = array('Kỳ ' . $data['draw']['ky']);
} elseif ($page === 'province') {
    $region = gosc_lot_province($data['target'])['region'];
    $crumbs[] = array(gosc_lottery_name($region), gosc_lottery_url($region));
    $crumbs[] = array(gosc_lottery_name($data['target']));
} elseif ($data['dated']) {
    $crumbs[] = array(gosc_lottery_name($data['target']), gosc_lottery_url($data['target']));
    $crumbs[] = array(gosc_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'));
} else {
    $crumbs[] = array(gosc_lottery_name($data['target']));
}
$lead = match ($page) {
    'hub' => gosc_seo_text('lottery', 'short'),
    'vietlott' => 'Đủ 7 sản phẩm: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18.',
    'vlgame' => $game['note'] . '. ' . gosc_lot_vl_schedule($data['game']) . '.',
    'vlky' => gosc_date_label($data['draw']['d']) . '. ' . $game['note'] . '.',
    'province' => 'Mở thưởng ' . $data['days'] . ' hằng tuần, lúc ' . gosc_lot_regions()[$region]['start'] . '.',
    default => gosc_date_label($data['day']) . ', mở thưởng từ ' . gosc_lot_regions()[$data['target']]['start'] . '.',
};
$heading = match (true) {
    $page === 'hub' => 'Xổ số hôm nay',
    $page === 'vietlott' => 'Vietlott',
    $page === 'vlgame' => 'Kết quả ' . $game['name'],
    $page === 'vlky' => $game['name'] . ' kỳ ' . $data['draw']['ky'],
    !empty($data['dated']) => 'Xổ số ' . gosc_lottery_name($data['target']) . ' ngày ' . gosc_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'),
    default => 'Xổ số ' . gosc_lottery_name($data['target']),
};
?>
<div class="gosc-envelope">
    <?php echo gosc_page_top($crumbs, $heading, $lead); ?>
    <div class="gosc-mesh">
        <div class="gosc-flow">
            <nav class="gosc-tabstack gosc-sta-links" aria-label="Chọn miền">
                <?php foreach (array_merge(array_keys(gosc_lot_regions()), array('vietlott')) as $key) :
                    $on = $key === (in_array($page, array('vietlott', 'vlgame', 'vlky'), true) ? 'vietlott' : ($data['target'] ?? '')); ?>
                    <a href="<?php echo esc_url(gosc_lottery_url($key)); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html($key === 'vietlott' ? 'Vietlott' : gosc_lottery_name($key)); ?></a>
                <?php endforeach; ?>
            </nav>
            <?php
            if ($page === 'hub') {
                echo '<div class="gosc-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gosc_lot_card($draw, $draw['region'] === 'mb');
                }
                foreach (array_keys(gosc_lot_vietlott_games()) as $key) {
                    $newest = gosc_lot_vl_draws($key, 1)[0] ?? null;
                    echo $newest ? gosc_lot_vl_card($newest) : '';
                }
                echo '</div>';
                echo $data['draws'] ? '' : gosc_empty('Chưa tải được kết quả xổ số. Bạn thử lại sau ít phút.');
                echo gosc_card('Xem theo tỉnh', gosc_lot_provinces_nav());
                echo gosc_intro('lottery');
            } elseif ($page === 'vietlott') {
                echo gosc_lot_vl_nav('');
                echo '<div class="gosc-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gosc_lot_vl_card($draw);
                }
                echo '</div>';
                echo $data['draws'] ? '' : gosc_empty('Chưa tải được kết quả Vietlott. Bạn thử lại sau ít phút.');
                $rows = '';
                foreach (gosc_lot_vl_games() as $key => $g) {
                    $rows .= '<li><a href="' . esc_url(gosc_lot_vl_url($key)) . '">' . esc_html($g['name']) . '</a><span>' . esc_html(gosc_lot_vl_schedule($key)) . '</span><b>' . esc_html($g['note']) . '</b></li>';
                }
                echo gosc_card('Lịch mở thưởng Vietlott', '<ol class="gosc-lot-past gosc-sta-vl">' . $rows . '</ol>');
            } elseif ($page === 'vlgame') {
                echo gosc_lot_vl_nav($data['game']);
                echo gosc_lot_vl_card($data['draw'], true);
                echo $data['past'] ? gosc_card($game['name'] . ': các kỳ trước', gosc_lot_vl_past($data['past'])) : '';
            } elseif ($page === 'vlky') {
                echo gosc_lot_vl_turns($data);
                echo gosc_lot_vl_card($data['draw'], true);
            } elseif ($page === 'province') {
                foreach ($data['draws'] as $i => $draw) {
                    echo '<section class="gosc-unit gosc-lot"><header class="gosc-unit-toprow"><h2>' . esc_html(gosc_lot_province($data['target'])['code']) . ' <small>' . esc_html(gosc_date_label($draw['d'])) . '</small></h2>'
                        . '<a href="' . esc_url(gosc_lottery_url($region, $draw['d'])) . '">Cả ' . esc_html(gosc_lottery_name($region)) . '</a></header><div class="gosc-lot-bulk">' . gosc_lot_table($draw) . ($i === 0 ? gosc_lot_heads($draw) : '') . '</div></section>';
                }
                echo gosc_card('Tỉnh khác', gosc_lot_provinces_nav());
            } else {
                echo gosc_lot_days($data['target'], $data['day']);
                echo $data['draw'] ? gosc_lot_card($data['draw'], true) : gosc_card(gosc_date_label($data['day']), gosc_empty('Hôm nay chưa quay. Kết quả hiện ở đây từ ' . gosc_lot_regions()[$data['target']]['start'] . '.'));
                if (!$data['dated']) {
                    foreach (array_slice(gosc_lot_region_draws($data['target'], 5), 1, 2) as $draw) {
                        echo gosc_lot_card($draw);
                    }
                }
            }
            ?>
        </div>
        <aside class="gosc-stackcol"><?php echo gosc_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
