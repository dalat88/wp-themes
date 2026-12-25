<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdlv-holder">
    <section class="bdlv-tray bdlv-forgot">
        <p class="bdlv-forgot-passcode">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bdlv-forgot-refs">
            <a class="bdlv-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bdlv-control bdlv-may-ghost" href="<?php echo esc_url(bdlv_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bdlv-control bdlv-may-ghost" href="<?php echo esc_url(bdlv_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
