<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="ccb-container">
    <section class="ccb-pane ccb-forgot">
        <p class="ccb-forgot-figure">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="ccb-forgot-jumps">
            <a class="ccb-press" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="ccb-press ccb-at-ghost" href="<?php echo esc_url(ccb_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="ccb-press ccb-at-ghost" href="<?php echo esc_url(ccb_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
