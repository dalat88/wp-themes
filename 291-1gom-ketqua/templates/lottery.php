<?php
defined('ABSPATH') || exit;
$ctx = gokq_ctx();
$data = $ctx['data'];
$page = $data['page'];
$game = isset($data['game']) ? gokq_lot_vl_games()[$data['game']] : null;
get_header();

$crumbs = array(array('Xổ số', gokq_url('lottery')));
if ($page === 'hub') {
    $crumbs = array(array('Xổ số'));
} elseif ($page === 'vietlott') {
    $crumbs[] = array('Vietlott');
} elseif ($page === 'vlgame') {
    $crumbs[] = array('Vietlott', gokq_lot_vl_url());
    $crumbs[] = array($game['name']);
} elseif ($page === 'vlky') {
    $crumbs[] = array('Vietlott', gokq_lot_vl_url());
    $crumbs[] = array($game['name'], gokq_lot_vl_url($data['game']));
    $crumbs[] = array('Kỳ ' . $data['draw']['ky']);
} elseif ($page === 'province') {
    $region = gokq_lot_province($data['target'])['region'];
    $crumbs[] = array(gokq_lottery_name($region), gokq_lottery_url($region));
    $crumbs[] = array(gokq_lottery_name($data['target']));
} elseif ($data['dated']) {
    $crumbs[] = array(gokq_lottery_name($data['target']), gokq_lottery_url($data['target']));
    $crumbs[] = array(gokq_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'));
} else {
    $crumbs[] = array(gokq_lottery_name($data['target']));
}
$lead = match ($page) {
    'hub' => gokq_seo_text('lottery', 'short'),
    'vietlott' => 'Đủ 7 sản phẩm: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18.',
    'vlgame' => $game['note'] . '. ' . gokq_lot_vl_schedule($data['game']) . '.',
    'vlky' => gokq_date_label($data['draw']['d']) . '. ' . $game['note'] . '.',
    'province' => 'Mở thưởng ' . $data['days'] . ' hằng tuần, lúc ' . gokq_lot_regions()[$region]['start'] . '.',
    default => gokq_date_label($data['day']) . ', mở thưởng từ ' . gokq_lot_regions()[$data['target']]['start'] . '.',
};
$heading = match (true) {
    $page === 'hub' => 'Xổ số hôm nay',
    $page === 'vietlott' => 'Vietlott',
    $page === 'vlgame' => 'Kết quả ' . $game['name'],
    $page === 'vlky' => $game['name'] . ' kỳ ' . $data['draw']['ky'],
    !empty($data['dated']) => 'Xổ số ' . gokq_lottery_name($data['target']) . ' ngày ' . gokq_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'),
    default => 'Xổ số ' . gokq_lottery_name($data['target']),
};
?>
<div class="gokq-casing">
    <?php echo gokq_page_top($crumbs, $heading, $lead); ?>
    <div class="gokq-layout">
        <div class="gokq-flow">
            <nav class="gokq-tabbox gokq-so-links" aria-label="Chọn miền">
                <?php foreach (array_merge(array_keys(gokq_lot_regions()), array('vietlott')) as $key) :
                    $on = $key === (in_array($page, array('vietlott', 'vlgame', 'vlky'), true) ? 'vietlott' : ($data['target'] ?? '')); ?>
                    <a href="<?php echo esc_url(gokq_lottery_url($key)); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html($key === 'vietlott' ? 'Vietlott' : gokq_lottery_name($key)); ?></a>
                <?php endforeach; ?>
            </nav>
            <?php
            if ($page === 'hub') {
                echo '<div class="gokq-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gokq_lot_card($draw, $draw['region'] === 'mb');
                }
                foreach (array_keys(gokq_lot_vietlott_games()) as $key) {
                    $newest = gokq_lot_vl_draws($key, 1)[0] ?? null;
                    echo $newest ? gokq_lot_vl_card($newest) : '';
                }
                echo '</div>';
                echo $data['draws'] ? '' : gokq_empty('Chưa tải được kết quả xổ số. Bạn thử lại sau ít phút.');
                echo gokq_card('Xem theo tỉnh', gokq_lot_provinces_nav());
                echo gokq_intro('lottery');
            } elseif ($page === 'vietlott') {
                echo gokq_lot_vl_nav('');
                echo '<div class="gokq-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo gokq_lot_vl_card($draw);
                }
                echo '</div>';
                echo $data['draws'] ? '' : gokq_empty('Chưa tải được kết quả Vietlott. Bạn thử lại sau ít phút.');
                $rows = '';
                foreach (gokq_lot_vl_games() as $key => $g) {
                    $rows .= '<li><a href="' . esc_url(gokq_lot_vl_url($key)) . '">' . esc_html($g['name']) . '</a><span>' . esc_html(gokq_lot_vl_schedule($key)) . '</span><b>' . esc_html($g['note']) . '</b></li>';
                }
                echo gokq_card('Lịch mở thưởng Vietlott', '<ol class="gokq-lot-past gokq-so-vl">' . $rows . '</ol>');
            } elseif ($page === 'vlgame') {
                echo gokq_lot_vl_nav($data['game']);
                echo gokq_lot_vl_card($data['draw'], true);
                echo $data['past'] ? gokq_card($game['name'] . ': các kỳ trước', gokq_lot_vl_past($data['past'])) : '';
            } elseif ($page === 'vlky') {
                echo gokq_lot_vl_turns($data);
                echo gokq_lot_vl_card($data['draw'], true);
            } elseif ($page === 'province') {
                foreach ($data['draws'] as $i => $draw) {
                    echo '<section class="gokq-bay gokq-lot"><header class="gokq-bay-masthead"><h2>' . esc_html(gokq_lot_province($data['target'])['code']) . ' <small>' . esc_html(gokq_date_label($draw['d'])) . '</small></h2>'
                        . '<a href="' . esc_url(gokq_lottery_url($region, $draw['d'])) . '">Cả ' . esc_html(gokq_lottery_name($region)) . '</a></header><div class="gokq-lot-content">' . gokq_lot_table($draw) . ($i === 0 ? gokq_lot_heads($draw) : '') . '</div></section>';
                }
                echo gokq_card('Tỉnh khác', gokq_lot_provinces_nav());
            } else {
                echo gokq_lot_days($data['target'], $data['day']);
                echo $data['draw'] ? gokq_lot_card($data['draw'], true) : gokq_card(gokq_date_label($data['day']), gokq_empty('Hôm nay chưa quay. Kết quả hiện ở đây từ ' . gokq_lot_regions()[$data['target']]['start'] . '.'));
                if (!$data['dated']) {
                    foreach (array_slice(gokq_lot_region_draws($data['target'], 5), 1, 2) as $draw) {
                        echo gokq_lot_card($draw);
                    }
                }
            }
            ?>
        </div>
        <aside class="gokq-colbox"><?php echo gokq_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
