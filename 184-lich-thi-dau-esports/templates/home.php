<?php
defined('ABSPATH') || exit;

$span = s190_es_span(-1, 14);
$days = s190_tally($span['items']);
$today = s190_es_day(s190_day());
$n = s190_event_counts($today['items']);
$top = s190_top($today['items'], 9);
$late = !$top;
if ($late) {
    $top = s190_top(array_filter($span['items'], fn ($e) => $e['ts'] > time()), 9);
}
$past = array_slice(array_reverse(s190_event_pick($today['items'], 'ft')), 0, 6);
$known = array_filter($days, fn ($row) => $row);
?>
<div class="s190-holder s190-desk">
    <section class="s190-desk-month">
        <header>
            <h1>Lịch thi đấu esports tháng <?php echo esc_html(s190_time('n/Y')); ?></h1>
            <p>Ô đậm là ngày nhiều trận. Bấm một ô để mở ngày đó. Trang đọc trước lịch tới <?php echo esc_html(gmdate('d/m', strtotime(s190_day(14)))); ?>.</p>
        </header>
        <?php echo $known ? s190_month($days) : s190_none($span, 'Nguồn chưa trả về ngày nào có trận.'); ?>
        <p class="s190-scale"><span>Ít</span><i class="s190-heat-1"></i><i class="s190-heat-2"></i><i class="s190-heat-3"></i><i class="s190-heat-4"></i><i class="s190-heat-5"></i><span>Nhiều</span><span class="s190-scale-none"><i class="s190-cell-blank"></i>Ngày đã xoá khỏi bộ nhớ hoặc chưa tới lượt đọc</span></p>
    </section>
    <section class="s190-desk-day">
        <header><h2><?php echo $late ? 'Trận kế tiếp' : 'Còn lại hôm nay'; ?></h2><p><?php echo (int) $n['live']; ?> đang đấu, <?php echo (int) $n['ns']; ?> chờ giờ</p></header>
        <div class="s190-playing-zone" id="s190-agenda" data-live><?php echo $top ? s190_agenda($top) : s190_none($today, 'Không còn trận nào trong hôm nay và hai tuần tới.'); ?><?php echo s190_stamp($today); ?></div>
        <p><a class="s190-button" href="<?php echo esc_url(s190_url('es-day')); ?>">Mở đủ <?php echo (int) $n['all']; ?> trận hôm nay</a></p>
    </section>
</div>
<?php if ($known) : ?>
    <section class="s190-holder s190-shelf">
        <header><h2>Game nào đấu ngày nào</h2><p>Mỗi hàng một game, mỗi cột một ngày, số trong ô là số trận.</p></header>
        <?php echo s190_matrix($days); ?>
    </section>
<?php endif; ?>
<section class="s190-holder s190-shelf">
    <header><h2>Bảy ngày tới</h2><p>Mỗi ngày bốn trận thuộc hạng giải cao nhất mà nguồn ghi nhận.</p></header>
    <?php echo s190_week($span['items']); ?>
</section>
<?php if ($past) : ?>
    <section class="s190-holder s190-shelf">
        <header><h2>Đã gạch khỏi lịch hôm nay</h2><a href="<?php echo esc_url(s190_url('es-results')); ?>">Kết quả các ngày trước</a></header>
        <div class="s190-finished"><?php echo implode('', array_map('s190_ui_event', $past)); ?></div>
    </section>
<?php endif; ?>
<?php if ($reads = s190_posts(8)) : ?>
    <section class="s190-holder s190-shelf">
        <header><h2>Bài đăng theo ngày</h2><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Xem mọi bài</a></header>
        <div class="s190-items"><?php echo implode('', array_map('s190_ui_post', $reads)); ?></div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s190-prose s190-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
