<?php
defined('ABSPATH') || exit;
?>
<div class="s249-touchline">
    <div class="s249-touch-head">
        <h1>Trận đấu trực tiếp</h1>
        <p>Đồng hồ, tỷ số, bàn và thẻ chạy theo từng phút. Trang tường thuật <b>bằng số và chữ, không chiếu hình trận đấu</b>.</p>
    </div>
    <?php echo s249_board_home(); ?>
    <?php echo s249_posts_zone('Ghi từ khu kỹ thuật', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s249-prose s249-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
