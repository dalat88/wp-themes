<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="tls-holder">
    <section class="tls-tray tls-resetkey">
        <p class="tls-resetkey-sixer">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="tls-resetkey-jumps">
            <a class="tls-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="tls-control tls-by-ghost" href="<?php echo esc_url(tls_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="tls-control tls-by-ghost" href="<?php echo esc_url(tls_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
