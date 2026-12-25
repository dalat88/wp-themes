<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="skn-envelope">
    <section class="skn-module skn-forgot">
        <p class="skn-forgot-passcode">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="skn-forgot-shortcuts">
            <a class="skn-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="skn-action skn-by-ghost" href="<?php echo esc_url(skn_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="skn-action skn-by-ghost" href="<?php echo esc_url(skn_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
