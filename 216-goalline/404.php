<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gl-holder">
    <section class="gl-module gl-resetkey">
        <p class="gl-resetkey-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="gl-resetkey-shortcuts">
            <a class="gl-push" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="gl-push gl-can-ghost" href="<?php echo esc_url(gl_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="gl-push gl-can-ghost" href="<?php echo esc_url(gl_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
