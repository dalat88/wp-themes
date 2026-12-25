<?php
defined('ABSPATH') || exit;
$ctx = goar_ctx();
$data = $ctx['data'];
$page = $data['page'];
$game = isset($data['game']) ? goar_lot_vl_games()[$data['game']] : null;
get_header();

$crumbs = array(array('Xổ số', goar_url('lottery')));
if ($page === 'hub') {
    $crumbs = array(array('Xổ số'));
} elseif ($page === 'vietlott') {
    $crumbs[] = array('Vietlott');
} elseif ($page === 'vlgame') {
    $crumbs[] = array('Vietlott', goar_lot_vl_url());
    $crumbs[] = array($game['name']);
} elseif ($page === 'vlky') {
    $crumbs[] = array('Vietlott', goar_lot_vl_url());
    $crumbs[] = array($game['name'], goar_lot_vl_url($data['game']));
    $crumbs[] = array('Kỳ ' . $data['draw']['ky']);
} elseif ($page === 'province') {
    $region = goar_lot_province($data['target'])['region'];
    $crumbs[] = array(goar_lottery_name($region), goar_lottery_url($region));
    $crumbs[] = array(goar_lottery_name($data['target']));
} elseif ($data['dated']) {
    $crumbs[] = array(goar_lottery_name($data['target']), goar_lottery_url($data['target']));
    $crumbs[] = array(goar_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'));
} else {
    $crumbs[] = array(goar_lottery_name($data['target']));
}
$lead = match ($page) {
    'hub' => goar_seo_text('lottery', 'short'),
    'vietlott' => 'Đủ 7 sản phẩm: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18.',
    'vlgame' => $game['note'] . '. ' . goar_lot_vl_schedule($data['game']) . '.',
    'vlky' => goar_date_label($data['draw']['d']) . '. ' . $game['note'] . '.',
    'province' => 'Mở thưởng ' . $data['days'] . ' hằng tuần, lúc ' . goar_lot_regions()[$region]['start'] . '.',
    default => goar_date_label($data['day']) . ', mở thưởng từ ' . goar_lot_regions()[$data['target']]['start'] . '.',
};
$heading = match (true) {
    $page === 'hub' => 'Xổ số hôm nay',
    $page === 'vietlott' => 'Vietlott',
    $page === 'vlgame' => 'Kết quả ' . $game['name'],
    $page === 'vlky' => $game['name'] . ' kỳ ' . $data['draw']['ky'],
    !empty($data['dated']) => 'Xổ số ' . goar_lottery_name($data['target']) . ' ngày ' . goar_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'),
    default => 'Xổ số ' . goar_lottery_name($data['target']),
};
?>
<div class="goar-holder">
    <?php echo goar_page_top($crumbs, $heading, $lead); ?>
    <div class="goar-mesh">
        <div class="goar-roll">
            <nav class="goar-tabgroup goar-at-links" aria-label="Chọn miền">
                <?php foreach (array_merge(array_keys(goar_lot_regions()), array('vietlott')) as $key) :
                    $on = $key === (in_array($page, array('vietlott', 'vlgame', 'vlky'), true) ? 'vietlott' : ($data['target'] ?? '')); ?>
                    <a href="<?php echo esc_url(goar_lottery_url($key)); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html($key === 'vietlott' ? 'Vietlott' : goar_lottery_name($key)); ?></a>
                <?php endforeach; ?>
            </nav>
            <?php
            if ($page === 'hub') {
                echo '<div class="goar-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo goar_lot_card($draw, $draw['region'] === 'mb');
                }
                foreach (array_keys(goar_lot_vietlott_games()) as $key) {
                    $newest = goar_lot_vl_draws($key, 1)[0] ?? null;
                    echo $newest ? goar_lot_vl_card($newest) : '';
                }
                echo '</div>';
                echo $data['draws'] ? '' : goar_empty('Chưa tải được kết quả xổ số. Bạn thử lại sau ít phút.');
                echo goar_card('Xem theo tỉnh', goar_lot_provinces_nav());
                echo goar_intro('lottery');
            } elseif ($page === 'vietlott') {
                echo goar_lot_vl_nav('');
                echo '<div class="goar-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo goar_lot_vl_card($draw);
                }
                echo '</div>';
                echo $data['draws'] ? '' : goar_empty('Chưa tải được kết quả Vietlott. Bạn thử lại sau ít phút.');
                $rows = '';
                foreach (goar_lot_vl_games() as $key => $g) {
                    $rows .= '<li><a href="' . esc_url(goar_lot_vl_url($key)) . '">' . esc_html($g['name']) . '</a><span>' . esc_html(goar_lot_vl_schedule($key)) . '</span><b>' . esc_html($g['note']) . '</b></li>';
                }
                echo goar_card('Lịch mở thưởng Vietlott', '<ol class="goar-lot-past goar-at-vl">' . $rows . '</ol>');
            } elseif ($page === 'vlgame') {
                echo goar_lot_vl_nav($data['game']);
                echo goar_lot_vl_card($data['draw'], true);
                echo $data['past'] ? goar_card($game['name'] . ': các kỳ trước', goar_lot_vl_past($data['past'])) : '';
            } elseif ($page === 'vlky') {
                echo goar_lot_vl_turns($data);
                echo goar_lot_vl_card($data['draw'], true);
            } elseif ($page === 'province') {
                foreach ($data['draws'] as $i => $draw) {
                    echo '<section class="goar-shelf goar-lot"><header class="goar-shelf-capline"><h2>' . esc_html(goar_lot_province($data['target'])['code']) . ' <small>' . esc_html(goar_date_label($draw['d'])) . '</small></h2>'
                        . '<a href="' . esc_url(goar_lottery_url($region, $draw['d'])) . '">Cả ' . esc_html(goar_lottery_name($region)) . '</a></header><div class="goar-lot-core">' . goar_lot_table($draw) . ($i === 0 ? goar_lot_heads($draw) : '') . '</div></section>';
                }
                echo goar_card('Tỉnh khác', goar_lot_provinces_nav());
            } else {
                echo goar_lot_days($data['target'], $data['day']);
                echo $data['draw'] ? goar_lot_card($data['draw'], true) : goar_card(goar_date_label($data['day']), goar_empty('Hôm nay chưa quay. Kết quả hiện ở đây từ ' . goar_lot_regions()[$data['target']]['start'] . '.'));
                if (!$data['dated']) {
                    foreach (array_slice(goar_lot_region_draws($data['target'], 5), 1, 2) as $draw) {
                        echo goar_lot_card($draw);
                    }
                }
            }
            ?>
        </div>
        <aside class="goar-vertical"><?php echo goar_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
