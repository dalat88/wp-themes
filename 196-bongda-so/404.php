<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdso-envelope">
    <section class="bdso-section bdso-rescue">
        <p class="bdso-rescue-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bdso-rescue-jumps">
            <a class="bdso-button" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bdso-button bdso-by-ghost" href="<?php echo esc_url(bdso_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bdso-button bdso-by-ghost" href="<?php echo esc_url(bdso_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
