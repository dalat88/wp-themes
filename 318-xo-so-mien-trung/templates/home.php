<?php
defined('ABSPATH') || exit;

$list = s155_lot_history('mt', 4);
$draw = $list['items'][0] ?? null;
$stats = s155_lot_stats('mt', 30);
$posts = s155_posts(6);
?>
<section class="s155-beach">
    <div class="s155-holder s155-beach-in">
        <div class="s155-beach-say">
            <div>
                <h1>Kết quả xổ số miền Trung</h1>
                <p><?php echo $draw ? esc_html(s155_day_label($draw['day']) . '/' . substr($draw['day'], 0, 4) . '. Các đài ' . implode(', ', array_column($draw['boards'], 'name')) . '.') : 'Chưa đọc được kỳ quay nào.'; ?></p>
                <?php echo s155_countdown(s155_region_next('mt'), 'Kỳ tới'); ?>
            </div>
            <div class="s155-beach-past">
                <h2>Ba kỳ trước</h2>
                <ul>
                    <?php foreach (array_slice($list['items'], 1) as $d) : ?>
                        <li><a href="<?php echo esc_url(s155_url('lot-region', array('mt', $d['day']))); ?>"><b><?php echo esc_html(s155_weekday($d['day'], true) . ' ' . s155_time('d/m', s155_day_ts($d['day']))); ?></b><?php echo esc_html(implode(', ', array_column($d['boards'], 'name'))); ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <a class="s155-button" href="<?php echo esc_url(s155_url('lot-ticket')); ?>">Kiểm tra vé</a>
            </div>
        </div>
        <?php echo s155_live('home', $draw ? s155_ui_board($draw) : s155_none($list, 'Chưa có kỳ miền Trung nào.'), s155_draw_zone(), $draw['day'] ?? ''); ?>
    </div>
</section>
<section class="s155-dune s155-dune-one">
    <div class="s155-holder s155-dune-split">
        <div>
            <h2>Bãi sỏi 00 tới 99</h2>
            <p>Mỗi viên là hai số cuối của một giải. Viên to là cặp đã về nhiều trong <?php echo (int) $stats['draws']; ?> ngày quay gần đây.</p>
            <p>Sỏi to hôm nay không hứa gì cho ngày mai: mọi cặp số vẫn có khả năng như nhau ở mỗi lượt quay.</p>
            <a href="<?php echo esc_url(s155_url('lot-stats')); ?>">Đổi số kỳ để đếm lại</a>
        </div>
        <?php echo $stats['draws'] ? s155_heat($stats['count']) : s155_none($stats, 'Chưa đủ kỳ để xếp sỏi.'); ?>
    </div>
</section>
<section class="s155-dune s155-dune-two">
    <div class="s155-holder">
        <h2>Mười bốn đài, dọc từ Bắc vào Nam</h2>
        <p>Chữ nhỏ là thứ quay trong tuần. Đài quay hôm nay được tô đậm.</p>
        <?php echo s155_coast(); ?>
    </div>
</section>
<?php if ($posts) : ?>
    <section class="s155-dune s155-dune-three">
        <div class="s155-holder">
            <header>
                <h2>Ngồi xuống đọc một chút</h2>
                <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Toàn bộ bài viết</a>
            </header>
            <?php echo s155_post_grid($posts, 's155-articles-tide'); ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s155-prose s155-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
