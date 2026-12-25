<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="skdc-outer">
    <section class="skdc-compartment skdc-restore">
        <p class="skdc-restore-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="skdc-restore-jumps">
            <a class="skdc-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="skdc-action skdc-sta-ghost" href="<?php echo esc_url(skdc_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="skdc-action skdc-sta-ghost" href="<?php echo esc_url(skdc_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
