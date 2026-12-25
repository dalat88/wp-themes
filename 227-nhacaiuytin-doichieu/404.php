<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="utdc-holder">
    <section class="utdc-module utdc-rescue">
        <p class="utdc-rescue-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="utdc-rescue-refs">
            <a class="utdc-push" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="utdc-push utdc-with-ghost" href="<?php echo esc_url(utdc_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="utdc-push utdc-with-ghost" href="<?php echo esc_url(utdc_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
