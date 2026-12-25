<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bzar-envelope">
    <section class="bzar-pane bzar-forgot">
        <p class="bzar-forgot-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bzar-forgot-pointers">
            <a class="bzar-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bzar-trigger bzar-st-ghost" href="<?php echo esc_url(bzar_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bzar-trigger bzar-st-ghost" href="<?php echo esc_url(bzar_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
