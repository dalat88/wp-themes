<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bznh-casing">
    <section class="bznh-section bznh-resetkey">
        <p class="bznh-resetkey-passcode">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bznh-resetkey-jumps">
            <a class="bznh-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bznh-action bznh-when-ghost" href="<?php echo esc_url(bznh_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bznh-action bznh-when-ghost" href="<?php echo esc_url(bznh_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
