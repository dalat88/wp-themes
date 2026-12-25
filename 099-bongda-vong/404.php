<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bzvo-envelope">
    <section class="bzvo-sheet bzvo-rescue">
        <p class="bzvo-rescue-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bzvo-rescue-anchors">
            <a class="bzvo-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bzvo-trigger bzvo-at-ghost" href="<?php echo esc_url(bzvo_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bzvo-trigger bzvo-at-ghost" href="<?php echo esc_url(bzvo_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
