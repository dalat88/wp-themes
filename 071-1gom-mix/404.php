<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gomx-casing">
    <section class="gomx-sheet gomx-forgot">
        <p class="gomx-forgot-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="gomx-forgot-anchors">
            <a class="gomx-button" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="gomx-button gomx-by-ghost" href="<?php echo esc_url(gomx_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="gomx-button gomx-by-ghost" href="<?php echo esc_url(gomx_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
