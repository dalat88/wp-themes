<?php
defined('ABSPATH') || exit;

$next = array();
foreach (array_keys(S156_REGIONS) as $region) {
    $next[$region] = s156_region_next($region);
}
asort($next);
$soon = (string) array_key_first($next);
$stats = s156_lot_stats('mb', 60);
$folders = '';
foreach (s156_post_cats() as $c) {
    $folders .= '<li><a href="' . esc_url($c['url']) . '">' . esc_html($c['name']) . '<small>' . $c['count'] . '</small></a></li>';
}
$games = '';
foreach (array('power655', 'mega645', 'lotto535') as $game) {
    $list = s156_vl($game, 1);
    $games .= '<div class="s156-game"><h3>' . esc_html(S156_VIETLOTT[$game][0]) . '</h3>' . ($list['items'] ? s156_ui_draw($game, $list['items'][0]) : s156_state($list, 'Chưa có kỳ nào.')) . '</div>';
}
?>
<div class="s156-desktop">
    <div class="s156-column">
        <section class="s156-hello">
            <h1>Xổ số trực tuyến ba miền</h1>
            <p>Ba bảng Nam, Trung, Bắc tự thêm số khi đang quay. Trên máy tính, bạn kéo thanh tiêu đề để dời cửa sổ và kéo góc dưới để đổi cỡ.</p>
            <?php echo s156_countdown($next[$soon], 'Buổi quay tới, ' . S156_REGIONS[$soon][0]); ?>
        </section>
        <?php echo s156_window('ve', 'Dò vé', s156_ticket_form(), '', 's156-win-ticket'); ?>
        <?php echo s156_window('dien-toan', 'Vé điện toán', $games, '<a href="' . esc_url(s156_url('vl-list')) . '">Mở cả bảy loại vé</a>', 's156-win-games'); ?>
    </div>
    <div class="s156-column s156-column-mid">
        <?php echo s156_region_window('mn'); ?>
        <?php echo s156_region_window('mt'); ?>
    </div>
    <div class="s156-column s156-column-end">
        <?php echo s156_region_window('mb'); ?>
        <?php echo s156_window('dem', 'Đếm hai số cuối, ' . $stats['draws'] . ' kỳ miền Bắc', $stats['draws'] ? s156_heat($stats['count']) . '<p class="s156-aside">Hàng là chữ số đầu, cột là chữ số cuối. Ô đậm là cặp đã về nhiều, không phải cặp sắp về.</p>' : s156_none($stats, 'Chưa đủ kỳ để đếm.'), '<a href="' . esc_url(s156_url('lot-stats')) . '">Đổi miền và số kỳ</a>', 's156-win-count'); ?>
    </div>
</div>
<?php if ($reads = s156_posts(10)) : ?>
    <div class="s156-explorer">
        <?php echo s156_window('tai-lieu', 'Tài liệu hướng dẫn', '<div class="s156-drive"><ul class="s156-folders">' . $folders . '</ul><div class="s156-files"><p aria-hidden="true"><span>Tên</span><span>Thư mục</span><span>Ngày</span></p>' . s156_post_grid($reads) . '</div></div>', '<a href="' . esc_url((string) get_permalink((int) get_option('page_for_posts'))) . '">Mở toàn bộ tài liệu</a>', 's156-win-files'); ?>
    </div>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s156-prose s156-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
