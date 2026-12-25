<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="utlv-container">
    <section class="utlv-unit utlv-restore">
        <p class="utlv-restore-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="utlv-restore-shortcuts">
            <a class="utlv-button" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="utlv-button utlv-st-ghost" href="<?php echo esc_url(utlv_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="utlv-button utlv-st-ghost" href="<?php echo esc_url(utlv_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
