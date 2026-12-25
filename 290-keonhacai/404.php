<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="knc-shellbox">
    <section class="knc-compartment knc-forgot">
        <p class="knc-forgot-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="knc-forgot-jumps">
            <a class="knc-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="knc-trigger knc-may-ghost" href="<?php echo esc_url(knc_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="knc-trigger knc-may-ghost" href="<?php echo esc_url(knc_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
