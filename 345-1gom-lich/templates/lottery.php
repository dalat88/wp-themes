<?php
defined('ABSPATH') || exit;
$ctx = goli_ctx();
$data = $ctx['data'];
$page = $data['page'];
$game = isset($data['game']) ? goli_lot_vl_games()[$data['game']] : null;
get_header();

$crumbs = array(array('Xổ số', goli_url('lottery')));
if ($page === 'hub') {
    $crumbs = array(array('Xổ số'));
} elseif ($page === 'vietlott') {
    $crumbs[] = array('Vietlott');
} elseif ($page === 'vlgame') {
    $crumbs[] = array('Vietlott', goli_lot_vl_url());
    $crumbs[] = array($game['name']);
} elseif ($page === 'vlky') {
    $crumbs[] = array('Vietlott', goli_lot_vl_url());
    $crumbs[] = array($game['name'], goli_lot_vl_url($data['game']));
    $crumbs[] = array('Kỳ ' . $data['draw']['ky']);
} elseif ($page === 'province') {
    $region = goli_lot_province($data['target'])['region'];
    $crumbs[] = array(goli_lottery_name($region), goli_lottery_url($region));
    $crumbs[] = array(goli_lottery_name($data['target']));
} elseif ($data['dated']) {
    $crumbs[] = array(goli_lottery_name($data['target']), goli_lottery_url($data['target']));
    $crumbs[] = array(goli_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'));
} else {
    $crumbs[] = array(goli_lottery_name($data['target']));
}
$lead = match ($page) {
    'hub' => goli_seo_text('lottery', 'short'),
    'vietlott' => 'Đủ 7 sản phẩm: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18.',
    'vlgame' => $game['note'] . '. ' . goli_lot_vl_schedule($data['game']) . '.',
    'vlky' => goli_date_label($data['draw']['d']) . '. ' . $game['note'] . '.',
    'province' => 'Mở thưởng ' . $data['days'] . ' hằng tuần, lúc ' . goli_lot_regions()[$region]['start'] . '.',
    default => goli_date_label($data['day']) . ', mở thưởng từ ' . goli_lot_regions()[$data['target']]['start'] . '.',
};
$heading = match (true) {
    $page === 'hub' => 'Xổ số hôm nay',
    $page === 'vietlott' => 'Vietlott',
    $page === 'vlgame' => 'Kết quả ' . $game['name'],
    $page === 'vlky' => $game['name'] . ' kỳ ' . $data['draw']['ky'],
    !empty($data['dated']) => 'Xổ số ' . goli_lottery_name($data['target']) . ' ngày ' . goli_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'),
    default => 'Xổ số ' . goli_lottery_name($data['target']),
};
?>
<div class="goli-container">
    <?php echo goli_page_top($crumbs, $heading, $lead); ?>
    <div class="goli-gridbox">
        <div class="goli-flow">
            <nav class="goli-tabholder goli-when-links" aria-label="Chọn miền">
                <?php foreach (array_merge(array_keys(goli_lot_regions()), array('vietlott')) as $key) :
                    $on = $key === (in_array($page, array('vietlott', 'vlgame', 'vlky'), true) ? 'vietlott' : ($data['target'] ?? '')); ?>
                    <a href="<?php echo esc_url(goli_lottery_url($key)); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html($key === 'vietlott' ? 'Vietlott' : goli_lottery_name($key)); ?></a>
                <?php endforeach; ?>
            </nav>
            <?php
            if ($page === 'hub') {
                echo '<div class="goli-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo goli_lot_card($draw, $draw['region'] === 'mb');
                }
                foreach (array_keys(goli_lot_vietlott_games()) as $key) {
                    $newest = goli_lot_vl_draws($key, 1)[0] ?? null;
                    echo $newest ? goli_lot_vl_card($newest) : '';
                }
                echo '</div>';
                echo $data['draws'] ? '' : goli_empty('Chưa tải được kết quả xổ số. Bạn thử lại sau ít phút.');
                echo goli_card('Xem theo tỉnh', goli_lot_provinces_nav());
                echo goli_intro('lottery');
            } elseif ($page === 'vietlott') {
                echo goli_lot_vl_nav('');
                echo '<div class="goli-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo goli_lot_vl_card($draw);
                }
                echo '</div>';
                echo $data['draws'] ? '' : goli_empty('Chưa tải được kết quả Vietlott. Bạn thử lại sau ít phút.');
                $rows = '';
                foreach (goli_lot_vl_games() as $key => $g) {
                    $rows .= '<li><a href="' . esc_url(goli_lot_vl_url($key)) . '">' . esc_html($g['name']) . '</a><span>' . esc_html(goli_lot_vl_schedule($key)) . '</span><b>' . esc_html($g['note']) . '</b></li>';
                }
                echo goli_card('Lịch mở thưởng Vietlott', '<ol class="goli-lot-past goli-when-vl">' . $rows . '</ol>');
            } elseif ($page === 'vlgame') {
                echo goli_lot_vl_nav($data['game']);
                echo goli_lot_vl_card($data['draw'], true);
                echo $data['past'] ? goli_card($game['name'] . ': các kỳ trước', goli_lot_vl_past($data['past'])) : '';
            } elseif ($page === 'vlky') {
                echo goli_lot_vl_turns($data);
                echo goli_lot_vl_card($data['draw'], true);
            } elseif ($page === 'province') {
                foreach ($data['draws'] as $i => $draw) {
                    echo '<section class="goli-block goli-lot"><header class="goli-block-capline"><h2>' . esc_html(goli_lot_province($data['target'])['code']) . ' <small>' . esc_html(goli_date_label($draw['d'])) . '</small></h2>'
                        . '<a href="' . esc_url(goli_lottery_url($region, $draw['d'])) . '">Cả ' . esc_html(goli_lottery_name($region)) . '</a></header><div class="goli-lot-content">' . goli_lot_table($draw) . ($i === 0 ? goli_lot_heads($draw) : '') . '</div></section>';
                }
                echo goli_card('Tỉnh khác', goli_lot_provinces_nav());
            } else {
                echo goli_lot_days($data['target'], $data['day']);
                echo $data['draw'] ? goli_lot_card($data['draw'], true) : goli_card(goli_date_label($data['day']), goli_empty('Hôm nay chưa quay. Kết quả hiện ở đây từ ' . goli_lot_regions()[$data['target']]['start'] . '.'));
                if (!$data['dated']) {
                    foreach (array_slice(goli_lot_region_draws($data['target'], 5), 1, 2) as $draw) {
                        echo goli_lot_card($draw);
                    }
                }
            }
            ?>
        </div>
        <aside class="goli-pillar"><?php echo goli_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
