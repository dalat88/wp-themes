<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bzvi-outer">
    <section class="bzvi-tray bzvi-rescue">
        <p class="bzvi-rescue-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bzvi-rescue-anchors">
            <a class="bzvi-button" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bzvi-button bzvi-by-ghost" href="<?php echo esc_url(bzvi_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bzvi-button bzvi-by-ghost" href="<?php echo esc_url(bzvi_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
