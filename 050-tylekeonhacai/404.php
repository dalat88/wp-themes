<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="tln-outer">
    <section class="tln-tray tln-forgot">
        <p class="tln-forgot-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="tln-forgot-jumps">
            <a class="tln-button" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="tln-button tln-so-ghost" href="<?php echo esc_url(tln_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="tln-button tln-so-ghost" href="<?php echo esc_url(tln_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
