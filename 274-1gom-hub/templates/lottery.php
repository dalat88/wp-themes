<?php
defined('ABSPATH') || exit;
$ctx = gohu_ctx();
$data = $ctx['data'];
$page = $data['page'];
$game = isset($data['game']) ? gohu_lot_vl_games()[$data['game']] : null;
get_header();

$crumbs = array(array('Xổ số', gohu_url('lottery')));
if ($page === 'hub') {
    $crumbs = array(array('Xổ số'));
} elseif ($page === 'vietlott') {
    $crumbs[] = array('Vietlott');
} elseif ($page === 'vlgame') {
    $crumbs[] = array('Vietlott', gohu_lot_vl_url());
    $crumbs[] = array($game['name']);
} elseif ($page === 'vlky') {
    $crumbs[] = array('Vietlott', gohu_lot_vl_url());
    $crumbs[] = array($game['name'], gohu_lot_vl_url($data['game']));
    $crumbs[] = array('Kỳ ' . $data['draw']['ky']);
} elseif ($page === 'province') {
    $region = gohu_lot_province($data['target'])['region'];
    $crumbs[] = array(gohu_lottery_name($region), gohu_lottery_url($region));
    $crumbs[] = array(gohu_lottery_name($data['target']));
} elseif ($data['dated']) {
    $crumbs[] = array(gohu_lottery_name($data['target']), gohu_lottery_url($data['target']));
    $crumbs[] = array(gohu_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'));
} else {
    $crumbs[] = array(gohu_lottery_name($data['target']));
}
$lead = match ($page) {
    'hub' => gohu_seo_text('lottery', 'short'),
    'vietlott' => 'Đủ 7 sản phẩm: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18.',
    'vlgame' => $game['note'] . '. ' . gohu_lot_vl_schedule($data['game']) . '.',
    'vlky' => gohu_date_label($data['draw']['d']) . '. ' . $game['note'] . '.',
    'province' => 'Mở thưởng ' . $data['days'] . ' hằng tuần, lúc ' . gohu_lot_regions()[$region]['start'] . '.',
    default => gohu_date_label($data['day']) . ', mở thưởng từ ' . gohu_lot_regions()[$data['target']]['start'] . '.',
};
$heading = match (true) {
    $page === 'hub' => 'Xổ số hôm nay',
    $page === 'vietlott' => 'Vietlott',
    $page === 'vlgame' => 'Kết quả ' . $game['name'],
    $page === 'vlky' => $game['name'] . ' kỳ ' . $data['draw']['ky'],
    !empty($data['dated']) => 'Xổ số ' . gohu_lottery_name($data['target']) . ' ngày ' . gohu_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'),
    default => 'Xổ số ' . gohu_lottery_name($data['target']),
};
?>
<div class="gohu-casing">
    <?php echo gohu_page_top($crumbs, $heading, $lead); ?>
    <div class="gohu-matrix">
        <div class="gohu-newsline">
            <nav class="gohu-tablist gohu-has-links" aria-label="Chọn miền">
                <?php foreach (array_merge(array_keys(gohu_lot_regions()), array('vietlott')) as $key) :
                    $on = $key === (in_array($page, array('vietlott', 'vlgame', 'vlky'), true) ? 'vietlott' : ($data['target'] ?? '')); ?>
                    <a href="<?php echo esc_url(gohu_lottery_url($key)); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html($key === 'vietlott' ? 'Vietlott' : gohu_lottery_name($key)); ?></a>
                <?php endforeach; ?>
            </nav>
            <?php
            if ($page === 'hub') {
                echo '<div class="gohu-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gohu_lot_card($draw, $draw['region'] === 'mb');
                }
                foreach (array_keys(gohu_lot_vietlott_games()) as $key) {
                    $newest = gohu_lot_vl_draws($key, 1)[0] ?? null;
                    echo $newest ? gohu_lot_vl_card($newest) : '';
                }
                echo '</div>';
                echo $data['draws'] ? '' : gohu_empty('Chưa tải được kết quả xổ số. Bạn thử lại sau ít phút.');
                echo gohu_card('Xem theo tỉnh', gohu_lot_provinces_nav());
                echo gohu_intro('lottery');
            } elseif ($page === 'vietlott') {
                echo gohu_lot_vl_nav('');
                echo '<div class="gohu-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gohu_lot_vl_card($draw);
                }
                echo '</div>';
                echo $data['draws'] ? '' : gohu_empty('Chưa tải được kết quả Vietlott. Bạn thử lại sau ít phút.');
                $rows = '';
                foreach (gohu_lot_vl_games() as $key => $g) {
                    $rows .= '<li><a href="' . esc_url(gohu_lot_vl_url($key)) . '">' . esc_html($g['name']) . '</a><span>' . esc_html(gohu_lot_vl_schedule($key)) . '</span><b>' . esc_html($g['note']) . '</b></li>';
                }
                echo gohu_card('Lịch mở thưởng Vietlott', '<ol class="gohu-lot-past gohu-has-vl">' . $rows . '</ol>');
            } elseif ($page === 'vlgame') {
                echo gohu_lot_vl_nav($data['game']);
                echo gohu_lot_vl_card($data['draw'], true);
                echo $data['past'] ? gohu_card($game['name'] . ': các kỳ trước', gohu_lot_vl_past($data['past'])) : '';
            } elseif ($page === 'vlky') {
                echo gohu_lot_vl_turns($data);
                echo gohu_lot_vl_card($data['draw'], true);
            } elseif ($page === 'province') {
                foreach ($data['draws'] as $i => $draw) {
                    echo '<section class="gohu-unit gohu-lot"><header class="gohu-unit-header"><h2>' . esc_html(gohu_lot_province($data['target'])['code']) . ' <small>' . esc_html(gohu_date_label($draw['d'])) . '</small></h2>'
                        . '<a href="' . esc_url(gohu_lottery_url($region, $draw['d'])) . '">Cả ' . esc_html(gohu_lottery_name($region)) . '</a></header><div class="gohu-lot-content">' . gohu_lot_table($draw) . ($i === 0 ? gohu_lot_heads($draw) : '') . '</div></section>';
                }
                echo gohu_card('Tỉnh khác', gohu_lot_provinces_nav());
            } else {
                echo gohu_lot_days($data['target'], $data['day']);
                echo $data['draw'] ? gohu_lot_card($data['draw'], true) : gohu_card(gohu_date_label($data['day']), gohu_empty('Hôm nay chưa quay. Kết quả hiện ở đây từ ' . gohu_lot_regions()[$data['target']]['start'] . '.'));
                if (!$data['dated']) {
                    foreach (array_slice(gohu_lot_region_draws($data['target'], 5), 1, 2) as $draw) {
                        echo gohu_lot_card($draw);
                    }
                }
            }
            ?>
        </div>
        <aside class="gohu-vertical"><?php echo gohu_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
