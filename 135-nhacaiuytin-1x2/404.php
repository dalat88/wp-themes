<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="utmw-shellbox">
    <section class="utmw-frame utmw-restore">
        <p class="utmw-restore-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="utmw-restore-anchors">
            <a class="utmw-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="utmw-trigger utmw-may-ghost" href="<?php echo esc_url(utmw_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="utmw-trigger utmw-may-ghost" href="<?php echo esc_url(utmw_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
