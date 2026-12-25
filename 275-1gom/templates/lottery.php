<?php
defined('ABSPATH') || exit;
$ctx = gom_ctx();
$data = $ctx['data'];
$page = $data['page'];
$game = isset($data['game']) ? gom_lot_vl_games()[$data['game']] : null;
get_header();

$crumbs = array(array('Xổ số', gom_url('lottery')));
if ($page === 'hub') {
    $crumbs = array(array('Xổ số'));
} elseif ($page === 'vietlott') {
    $crumbs[] = array('Vietlott');
} elseif ($page === 'vlgame') {
    $crumbs[] = array('Vietlott', gom_lot_vl_url());
    $crumbs[] = array($game['name']);
} elseif ($page === 'vlky') {
    $crumbs[] = array('Vietlott', gom_lot_vl_url());
    $crumbs[] = array($game['name'], gom_lot_vl_url($data['game']));
    $crumbs[] = array('Kỳ ' . $data['draw']['ky']);
} elseif ($page === 'province') {
    $region = gom_lot_province($data['target'])['region'];
    $crumbs[] = array(gom_lottery_name($region), gom_lottery_url($region));
    $crumbs[] = array(gom_lottery_name($data['target']));
} elseif ($data['dated']) {
    $crumbs[] = array(gom_lottery_name($data['target']), gom_lottery_url($data['target']));
    $crumbs[] = array(gom_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'));
} else {
    $crumbs[] = array(gom_lottery_name($data['target']));
}
$lead = match ($page) {
    'hub' => gom_seo_text('lottery', 'short'),
    'vietlott' => 'Đủ 7 sản phẩm: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18.',
    'vlgame' => $game['note'] . '. ' . gom_lot_vl_schedule($data['game']) . '.',
    'vlky' => gom_date_label($data['draw']['d']) . '. ' . $game['note'] . '.',
    'province' => 'Mở thưởng ' . $data['days'] . ' hằng tuần, lúc ' . gom_lot_regions()[$region]['start'] . '.',
    default => gom_date_label($data['day']) . ', mở thưởng từ ' . gom_lot_regions()[$data['target']]['start'] . '.',
};
$heading = match (true) {
    $page === 'hub' => 'Xổ số hôm nay',
    $page === 'vietlott' => 'Vietlott',
    $page === 'vlgame' => 'Kết quả ' . $game['name'],
    $page === 'vlky' => $game['name'] . ' kỳ ' . $data['draw']['ky'],
    !empty($data['dated']) => 'Xổ số ' . gom_lottery_name($data['target']) . ' ngày ' . gom_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'),
    default => 'Xổ số ' . gom_lottery_name($data['target']),
};
?>
<div class="gom-outer">
    <?php echo gom_page_top($crumbs, $heading, $lead); ?>
    <div class="gom-matrix">
        <div class="gom-listfeed">
            <nav class="gom-tabstack gom-as-links" aria-label="Chọn miền">
                <?php foreach (array_merge(array_keys(gom_lot_regions()), array('vietlott')) as $key) :
                    $on = $key === (in_array($page, array('vietlott', 'vlgame', 'vlky'), true) ? 'vietlott' : ($data['target'] ?? '')); ?>
                    <a href="<?php echo esc_url(gom_lottery_url($key)); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html($key === 'vietlott' ? 'Vietlott' : gom_lottery_name($key)); ?></a>
                <?php endforeach; ?>
            </nav>
            <?php
            if ($page === 'hub') {
                echo '<div class="gom-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gom_lot_card($draw, $draw['region'] === 'mb');
                }
                foreach (array_keys(gom_lot_vietlott_games()) as $key) {
                    $newest = gom_lot_vl_draws($key, 1)[0] ?? null;
                    echo $newest ? gom_lot_vl_card($newest) : '';
                }
                echo '</div>';
                echo $data['draws'] ? '' : gom_empty('Chưa tải được kết quả xổ số. Bạn thử lại sau ít phút.');
                echo gom_card('Xem theo tỉnh', gom_lot_provinces_nav());
                echo gom_intro('lottery');
            } elseif ($page === 'vietlott') {
                echo gom_lot_vl_nav('');
                echo '<div class="gom-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gom_lot_vl_card($draw);
                }
                echo '</div>';
                echo $data['draws'] ? '' : gom_empty('Chưa tải được kết quả Vietlott. Bạn thử lại sau ít phút.');
                $rows = '';
                foreach (gom_lot_vl_games() as $key => $g) {
                    $rows .= '<li><a href="' . esc_url(gom_lot_vl_url($key)) . '">' . esc_html($g['name']) . '</a><span>' . esc_html(gom_lot_vl_schedule($key)) . '</span><b>' . esc_html($g['note']) . '</b></li>';
                }
                echo gom_card('Lịch mở thưởng Vietlott', '<ol class="gom-lot-past gom-as-vl">' . $rows . '</ol>');
            } elseif ($page === 'vlgame') {
                echo gom_lot_vl_nav($data['game']);
                echo gom_lot_vl_card($data['draw'], true);
                echo $data['past'] ? gom_card($game['name'] . ': các kỳ trước', gom_lot_vl_past($data['past'])) : '';
            } elseif ($page === 'vlky') {
                echo gom_lot_vl_turns($data);
                echo gom_lot_vl_card($data['draw'], true);
            } elseif ($page === 'province') {
                foreach ($data['draws'] as $i => $draw) {
                    echo '<section class="gom-module gom-lot"><header class="gom-module-caption"><h2>' . esc_html(gom_lot_province($data['target'])['code']) . ' <small>' . esc_html(gom_date_label($draw['d'])) . '</small></h2>'
                        . '<a href="' . esc_url(gom_lottery_url($region, $draw['d'])) . '">Cả ' . esc_html(gom_lottery_name($region)) . '</a></header><div class="gom-lot-middle">' . gom_lot_table($draw) . ($i === 0 ? gom_lot_heads($draw) : '') . '</div></section>';
                }
                echo gom_card('Tỉnh khác', gom_lot_provinces_nav());
            } else {
                echo gom_lot_days($data['target'], $data['day']);
                echo $data['draw'] ? gom_lot_card($data['draw'], true) : gom_card(gom_date_label($data['day']), gom_empty('Hôm nay chưa quay. Kết quả hiện ở đây từ ' . gom_lot_regions()[$data['target']]['start'] . '.'));
                if (!$data['dated']) {
                    foreach (array_slice(gom_lot_region_draws($data['target'], 5), 1, 2) as $draw) {
                        echo gom_lot_card($draw);
                    }
                }
            }
            ?>
        </div>
        <aside class="gom-vertical"><?php echo gom_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
