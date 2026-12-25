<?php
defined('ABSPATH') || exit;
$ctx = lde_ctx();
$data = $ctx['data'];
$page = $data['page'];
$game = isset($data['game']) ? lde_lot_vl_games()[$data['game']] : null;
get_header();

$crumbs = array(array('Xổ số', lde_url('lottery')));
if ($page === 'hub') {
    $crumbs = array(array('Xổ số'));
} elseif ($page === 'vietlott') {
    $crumbs[] = array('Vietlott');
} elseif ($page === 'vlgame') {
    $crumbs[] = array('Vietlott', lde_lot_vl_url());
    $crumbs[] = array($game['name']);
} elseif ($page === 'vlky') {
    $crumbs[] = array('Vietlott', lde_lot_vl_url());
    $crumbs[] = array($game['name'], lde_lot_vl_url($data['game']));
    $crumbs[] = array('Kỳ ' . $data['draw']['ky']);
} elseif ($page === 'province') {
    $region = lde_lot_province($data['target'])['region'];
    $crumbs[] = array(lde_lottery_name($region), lde_lottery_url($region));
    $crumbs[] = array(lde_lottery_name($data['target']));
} elseif ($data['dated']) {
    $crumbs[] = array(lde_lottery_name($data['target']), lde_lottery_url($data['target']));
    $crumbs[] = array(lde_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'));
} else {
    $crumbs[] = array(lde_lottery_name($data['target']));
}
$lead = match ($page) {
    'hub' => lde_seo_text('lottery', 'short'),
    'vietlott' => 'Đủ 7 sản phẩm: Mega 6/45, Power 6/55, Lotto 5/35, Max 3D, Max 3D Pro, Keno và Bingo18.',
    'vlgame' => $game['note'] . '. ' . lde_lot_vl_schedule($data['game']) . '.',
    'vlky' => lde_date_label($data['draw']['d']) . '. ' . $game['note'] . '.',
    'province' => 'Mở thưởng ' . $data['days'] . ' hằng tuần, lúc ' . lde_lot_regions()[$region]['start'] . '.',
    default => lde_date_label($data['day']) . ', mở thưởng từ ' . lde_lot_regions()[$data['target']]['start'] . '.',
};
$heading = match (true) {
    $page === 'hub' => 'Xổ số hôm nay',
    $page === 'vietlott' => 'Vietlott',
    $page === 'vlgame' => 'Kết quả ' . $game['name'],
    $page === 'vlky' => $game['name'] . ' kỳ ' . $data['draw']['ky'],
    !empty($data['dated']) => 'Xổ số ' . lde_lottery_name($data['target']) . ' ngày ' . lde_time(strtotime($data['day'] . ' 12:00'), 'd/m/Y'),
    default => 'Xổ số ' . lde_lottery_name($data['target']),
};
?>
<div class="lde-casing">
    <?php echo lde_page_top($crumbs, $heading, $lead); ?>
    <div class="lde-lattice">
        <div class="lde-flow">
            <nav class="lde-tabgroup lde-at-links" aria-label="Chọn miền">
                <?php foreach (array_merge(array_keys(lde_lot_regions()), array('vietlott')) as $key) :
                    $on = $key === (in_array($page, array('vietlott', 'vlgame', 'vlky'), true) ? 'vietlott' : ($data['target'] ?? '')); ?>
                    <a href="<?php echo esc_url(lde_lottery_url($key)); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><?php echo esc_html($key === 'vietlott' ? 'Vietlott' : lde_lottery_name($key)); ?></a>
                <?php endforeach; ?>
            </nav>
            <?php
            if ($page === 'hub') {
                echo '<div class="lde-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo lde_lot_card($draw, $draw['region'] === 'mb');
                }
                foreach (array_keys(lde_lot_vietlott_games()) as $key) {
                    $newest = lde_lot_vl_draws($key, 1)[0] ?? null;
                    echo $newest ? lde_lot_vl_card($newest) : '';
                }
                echo '</div>';
                echo $data['draws'] ? '' : lde_empty('Chưa tải được kết quả xổ số. Bạn thử lại sau ít phút.');
                echo lde_card('Xem theo tỉnh', lde_lot_provinces_nav());
                echo lde_intro('lottery');
            } elseif ($page === 'vietlott') {
                echo lde_lot_vl_nav('');
                echo '<div class="lde-lot-hub">';
                foreach ($data['draws'] as $draw) {
                    echo lde_lot_vl_card($draw);
                }
                echo '</div>';
                echo $data['draws'] ? '' : lde_empty('Chưa tải được kết quả Vietlott. Bạn thử lại sau ít phút.');
                $rows = '';
                foreach (lde_lot_vl_games() as $key => $g) {
                    $rows .= '<li><a href="' . esc_url(lde_lot_vl_url($key)) . '">' . esc_html($g['name']) . '</a><span>' . esc_html(lde_lot_vl_schedule($key)) . '</span><b>' . esc_html($g['note']) . '</b></li>';
                }
                echo lde_card('Lịch mở thưởng Vietlott', '<ol class="lde-lot-past lde-at-vl">' . $rows . '</ol>');
            } elseif ($page === 'vlgame') {
                echo lde_lot_vl_nav($data['game']);
                echo lde_lot_vl_card($data['draw'], true);
                echo $data['past'] ? lde_card($game['name'] . ': các kỳ trước', lde_lot_vl_past($data['past'])) : '';
            } elseif ($page === 'vlky') {
                echo lde_lot_vl_turns($data);
                echo lde_lot_vl_card($data['draw'], true);
            } elseif ($page === 'province') {
                foreach ($data['draws'] as $i => $draw) {
                    echo '<section class="lde-section lde-lot"><header class="lde-section-capline"><h2>' . esc_html(lde_lot_province($data['target'])['code']) . ' <small>' . esc_html(lde_date_label($draw['d'])) . '</small></h2>'
                        . '<a href="' . esc_url(lde_lottery_url($region, $draw['d'])) . '">Cả ' . esc_html(lde_lottery_name($region)) . '</a></header><div class="lde-lot-middle">' . lde_lot_table($draw) . ($i === 0 ? lde_lot_heads($draw) : '') . '</div></section>';
                }
                echo lde_card('Tỉnh khác', lde_lot_provinces_nav());
            } else {
                echo lde_lot_days($data['target'], $data['day']);
                echo $data['draw'] ? lde_lot_card($data['draw'], true) : lde_card(lde_date_label($data['day']), lde_empty('Hôm nay chưa quay. Kết quả hiện ở đây từ ' . lde_lot_regions()[$data['target']]['start'] . '.'));
                if (!$data['dated']) {
                    foreach (array_slice(lde_lot_region_draws($data['target'], 5), 1, 2) as $draw) {
                        echo lde_lot_card($draw);
                    }
                }
            }
            ?>
        </div>
        <aside class="lde-pillar"><?php echo lde_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
