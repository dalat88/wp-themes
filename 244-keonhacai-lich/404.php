<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="knli-container">
    <section class="knli-frame knli-forgot">
        <p class="knli-forgot-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="knli-forgot-anchors">
            <a class="knli-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="knli-control knli-be-ghost" href="<?php echo esc_url(knli_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="knli-control knli-be-ghost" href="<?php echo esc_url(knli_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
