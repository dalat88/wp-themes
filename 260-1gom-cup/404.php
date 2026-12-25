<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gocu-envelope">
    <section class="gocu-block gocu-recover">
        <p class="gocu-recover-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="gocu-recover-shortcuts">
            <a class="gocu-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="gocu-trigger gocu-be-ghost" href="<?php echo esc_url(gocu_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="gocu-trigger gocu-be-ghost" href="<?php echo esc_url(gocu_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
