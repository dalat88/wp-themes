<?php
defined('ABSPATH') || exit;
$ctx = goxs_ctx();
$data = $ctx['data'];
$page = $data['page'];
$game = isset($data['game']) ? goxs_lot_vl_games()[$data['game']] : null;
get_header();

$crumbs = array(array('Xổ số', goxs_url('lottery')));
if ($page === 'hub') {
    $crumbs = array(array('Xổ số'));
} elseif ($page === 'vietlott') {
    $crumbs[] = array('Vietlott');
} elseif ($page === 'vlgame') {
    $crumbs[] = array('Vietlott', goxs_lot_vl_url());
    $crumbs[] = array($game['name']);
} elseif ($page === 'vlky') {
    $crumbs[] = array('Vietlott', goxs_lot_vl_url());
    $crumbs[] = array($game['name'], goxs_lot_vl_url($data['game']));
    $crumbs[] = array('Kỳ ' . $data['draw']['ky']);
} elseif ($page === 'province') {
    $region = goxs_lot_province($data['target'])['region'];
    $crumbs[] = array(goxs_lottery_name($region), goxs_lottery_url($region));
    $crumbs[] = array(goxs_lottery_name($data['target']));
} elseif ($data['dated']) {
    $crumbs[] = array(goxs_lottery_name($data['target']), goxs_lottery_url($data['target']));
    $crumbs[] = array(goxs_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'));
} else {
    $crumbs[] = array(goxs_lottery_name($data['target']));
}
$lead = match ($page) {
    'hub' => goxs_seo_text('lottery', 'short'),
    'vietlott' => 'Đủ 7 sản phẩm: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18.',
    'vlgame' => $game['note'] . '. ' . goxs_lot_vl_schedule($data['game']) . '.',
    'vlky' => goxs_date_label($data['draw']['d']) . '. ' . $game['note'] . '.',
    'province' => 'Mở thưởng ' . $data['days'] . ' hằng tuần, lúc ' . goxs_lot_regions()[$region]['start'] . '.',
    default => goxs_date_label($data['day']) . ', mở thưởng từ ' . goxs_lot_regions()[$data['target']]['start'] . '.',
};
$heading = match (true) {
    $page === 'hub' => 'Xổ số hôm nay',
    $page === 'vietlott' => 'Vietlott',
    $page === 'vlgame' => 'Kết quả ' . $game['name'],
    $page === 'vlky' => $game['name'] . ' kỳ ' . $data['draw']['ky'],
    !empty($data['dated']) => 'Xổ số ' . goxs_lottery_name($data['target']) . ' ngày ' . goxs_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'),
    default => 'Xổ số ' . goxs_lottery_name($data['target']),
};
?>
<div class="goxs-shellbox">
    <?php echo goxs_page_top($crumbs, $heading, $lead); ?>
    <div class="goxs-mesh">
        <div class="goxs-flow">
            <nav class="goxs-tabgroup goxs-at-links" aria-label="Chọn miền">
                <?php foreach (array_merge(array_keys(goxs_lot_regions()), array('vietlott')) as $key) :
                    $on = $key === (in_array($page, array('vietlott', 'vlgame', 'vlky'), true) ? 'vietlott' : ($data['target'] ?? '')); ?>
                    <a href="<?php echo esc_url(goxs_lottery_url($key)); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html($key === 'vietlott' ? 'Vietlott' : goxs_lottery_name($key)); ?></a>
                <?php endforeach; ?>
            </nav>
            <?php
            if ($page === 'hub') {
                echo '<div class="goxs-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo goxs_lot_card($draw, $draw['region'] === 'mb');
                }
                foreach (array_keys(goxs_lot_vietlott_games()) as $key) {
                    $newest = goxs_lot_vl_draws($key, 1)[0] ?? null;
                    echo $newest ? goxs_lot_vl_card($newest) : '';
                }
                echo '</div>';
                echo $data['draws'] ? '' : goxs_empty('Chưa tải được kết quả xổ số. Bạn thử lại sau ít phút.');
                echo goxs_card('Xem theo tỉnh', goxs_lot_provinces_nav());
                echo goxs_intro('lottery');
            } elseif ($page === 'vietlott') {
                echo goxs_lot_vl_nav('');
                echo '<div class="goxs-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo goxs_lot_vl_card($draw);
                }
                echo '</div>';
                echo $data['draws'] ? '' : goxs_empty('Chưa tải được kết quả Vietlott. Bạn thử lại sau ít phút.');
                $rows = '';
                foreach (goxs_lot_vl_games() as $key => $g) {
                    $rows .= '<li><a href="' . esc_url(goxs_lot_vl_url($key)) . '">' . esc_html($g['name']) . '</a><span>' . esc_html(goxs_lot_vl_schedule($key)) . '</span><b>' . esc_html($g['note']) . '</b></li>';
                }
                echo goxs_card('Lịch mở thưởng Vietlott', '<ol class="goxs-lot-past goxs-at-vl">' . $rows . '</ol>');
            } elseif ($page === 'vlgame') {
                echo goxs_lot_vl_nav($data['game']);
                echo goxs_lot_vl_card($data['draw'], true);
                echo $data['past'] ? goxs_card($game['name'] . ': các kỳ trước', goxs_lot_vl_past($data['past'])) : '';
            } elseif ($page === 'vlky') {
                echo goxs_lot_vl_turns($data);
                echo goxs_lot_vl_card($data['draw'], true);
            } elseif ($page === 'province') {
                foreach ($data['draws'] as $i => $draw) {
                    echo '<section class="goxs-slab goxs-lot"><header class="goxs-slab-masthead"><h2>' . esc_html(goxs_lot_province($data['target'])['code']) . ' <small>' . esc_html(goxs_date_label($draw['d'])) . '</small></h2>'
                        . '<a href="' . esc_url(goxs_lottery_url($region, $draw['d'])) . '">Cả ' . esc_html(goxs_lottery_name($region)) . '</a></header><div class="goxs-lot-core">' . goxs_lot_table($draw) . ($i === 0 ? goxs_lot_heads($draw) : '') . '</div></section>';
                }
                echo goxs_card('Tỉnh khác', goxs_lot_provinces_nav());
            } else {
                echo goxs_lot_days($data['target'], $data['day']);
                echo $data['draw'] ? goxs_lot_card($data['draw'], true) : goxs_card(goxs_date_label($data['day']), goxs_empty('Hôm nay chưa quay. Kết quả hiện ở đây từ ' . goxs_lot_regions()[$data['target']]['start'] . '.'));
                if (!$data['dated']) {
                    foreach (array_slice(goxs_lot_region_draws($data['target'], 5), 1, 2) as $draw) {
                        echo goxs_lot_card($draw);
                    }
                }
            }
            ?>
        </div>
        <aside class="goxs-column"><?php echo goxs_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
