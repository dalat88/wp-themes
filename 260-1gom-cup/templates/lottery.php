<?php
defined('ABSPATH') || exit;
$ctx = gocu_ctx();
$data = $ctx['data'];
$page = $data['page'];
$game = isset($data['game']) ? gocu_lot_vl_games()[$data['game']] : null;
get_header();

$crumbs = array(array('Xổ số', gocu_url('lottery')));
if ($page === 'hub') {
    $crumbs = array(array('Xổ số'));
} elseif ($page === 'vietlott') {
    $crumbs[] = array('Vietlott');
} elseif ($page === 'vlgame') {
    $crumbs[] = array('Vietlott', gocu_lot_vl_url());
    $crumbs[] = array($game['name']);
} elseif ($page === 'vlky') {
    $crumbs[] = array('Vietlott', gocu_lot_vl_url());
    $crumbs[] = array($game['name'], gocu_lot_vl_url($data['game']));
    $crumbs[] = array('Kỳ ' . $data['draw']['ky']);
} elseif ($page === 'province') {
    $region = gocu_lot_province($data['target'])['region'];
    $crumbs[] = array(gocu_lottery_name($region), gocu_lottery_url($region));
    $crumbs[] = array(gocu_lottery_name($data['target']));
} elseif ($data['dated']) {
    $crumbs[] = array(gocu_lottery_name($data['target']), gocu_lottery_url($data['target']));
    $crumbs[] = array(gocu_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'));
} else {
    $crumbs[] = array(gocu_lottery_name($data['target']));
}
$lead = match ($page) {
    'hub' => gocu_seo_text('lottery', 'short'),
    'vietlott' => 'Đủ 7 sản phẩm: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18.',
    'vlgame' => $game['note'] . '. ' . gocu_lot_vl_schedule($data['game']) . '.',
    'vlky' => gocu_date_label($data['draw']['d']) . '. ' . $game['note'] . '.',
    'province' => 'Mở thưởng ' . $data['days'] . ' hằng tuần, lúc ' . gocu_lot_regions()[$region]['start'] . '.',
    default => gocu_date_label($data['day']) . ', mở thưởng từ ' . gocu_lot_regions()[$data['target']]['start'] . '.',
};
$heading = match (true) {
    $page === 'hub' => 'Xổ số hôm nay',
    $page === 'vietlott' => 'Vietlott',
    $page === 'vlgame' => 'Kết quả ' . $game['name'],
    $page === 'vlky' => $game['name'] . ' kỳ ' . $data['draw']['ky'],
    !empty($data['dated']) => 'Xổ số ' . gocu_lottery_name($data['target']) . ' ngày ' . gocu_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'),
    default => 'Xổ số ' . gocu_lottery_name($data['target']),
};
?>
<div class="gocu-envelope">
    <?php echo gocu_page_top($crumbs, $heading, $lead); ?>
    <div class="gocu-lattice">
        <div class="gocu-roll">
            <nav class="gocu-tabkit gocu-be-links" aria-label="Chọn miền">
                <?php foreach (array_merge(array_keys(gocu_lot_regions()), array('vietlott')) as $key) :
                    $on = $key === (in_array($page, array('vietlott', 'vlgame', 'vlky'), true) ? 'vietlott' : ($data['target'] ?? '')); ?>
                    <a href="<?php echo esc_url(gocu_lottery_url($key)); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html($key === 'vietlott' ? 'Vietlott' : gocu_lottery_name($key)); ?></a>
                <?php endforeach; ?>
            </nav>
            <?php
            if ($page === 'hub') {
                echo '<div class="gocu-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gocu_lot_card($draw, $draw['region'] === 'mb');
                }
                foreach (array_keys(gocu_lot_vietlott_games()) as $key) {
                    $newest = gocu_lot_vl_draws($key, 1)[0] ?? null;
                    echo $newest ? gocu_lot_vl_card($newest) : '';
                }
                echo '</div>';
                echo $data['draws'] ? '' : gocu_empty('Chưa tải được kết quả xổ số. Bạn thử lại sau ít phút.');
                echo gocu_card('Xem theo tỉnh', gocu_lot_provinces_nav());
                echo gocu_intro('lottery');
            } elseif ($page === 'vietlott') {
                echo gocu_lot_vl_nav('');
                echo '<div class="gocu-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gocu_lot_vl_card($draw);
                }
                echo '</div>';
                echo $data['draws'] ? '' : gocu_empty('Chưa tải được kết quả Vietlott. Bạn thử lại sau ít phút.');
                $rows = '';
                foreach (gocu_lot_vl_games() as $key => $g) {
                    $rows .= '<li><a href="' . esc_url(gocu_lot_vl_url($key)) . '">' . esc_html($g['name']) . '</a><span>' . esc_html(gocu_lot_vl_schedule($key)) . '</span><b>' . esc_html($g['note']) . '</b></li>';
                }
                echo gocu_card('Lịch mở thưởng Vietlott', '<ol class="gocu-lot-past gocu-be-vl">' . $rows . '</ol>');
            } elseif ($page === 'vlgame') {
                echo gocu_lot_vl_nav($data['game']);
                echo gocu_lot_vl_card($data['draw'], true);
                echo $data['past'] ? gocu_card($game['name'] . ': các kỳ trước', gocu_lot_vl_past($data['past'])) : '';
            } elseif ($page === 'vlky') {
                echo gocu_lot_vl_turns($data);
                echo gocu_lot_vl_card($data['draw'], true);
            } elseif ($page === 'province') {
                foreach ($data['draws'] as $i => $draw) {
                    echo '<section class="gocu-block gocu-lot"><header class="gocu-block-heading"><h2>' . esc_html(gocu_lot_province($data['target'])['code']) . ' <small>' . esc_html(gocu_date_label($draw['d'])) . '</small></h2>'
                        . '<a href="' . esc_url(gocu_lottery_url($region, $draw['d'])) . '">Cả ' . esc_html(gocu_lottery_name($region)) . '</a></header><div class="gocu-lot-content">' . gocu_lot_table($draw) . ($i === 0 ? gocu_lot_heads($draw) : '') . '</div></section>';
                }
                echo gocu_card('Tỉnh khác', gocu_lot_provinces_nav());
            } else {
                echo gocu_lot_days($data['target'], $data['day']);
                echo $data['draw'] ? gocu_lot_card($data['draw'], true) : gocu_card(gocu_date_label($data['day']), gocu_empty('Hôm nay chưa quay. Kết quả hiện ở đây từ ' . gocu_lot_regions()[$data['target']]['start'] . '.'));
                if (!$data['dated']) {
                    foreach (array_slice(gocu_lot_region_draws($data['target'], 5), 1, 2) as $draw) {
                        echo gocu_lot_card($draw);
                    }
                }
            }
            ?>
        </div>
        <aside class="gocu-lane"><?php echo gocu_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
