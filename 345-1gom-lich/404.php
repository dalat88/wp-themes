<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="goli-container">
    <section class="goli-block goli-forgot">
        <p class="goli-forgot-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="goli-forgot-refs">
            <a class="goli-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="goli-action goli-when-ghost" href="<?php echo esc_url(goli_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="goli-action goli-when-ghost" href="<?php echo esc_url(goli_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
