<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="utou-outer">
    <section class="utou-module utou-missing">
        <p class="utou-missing-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="utou-missing-refs">
            <a class="utou-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="utou-trigger utou-be-ghost" href="<?php echo esc_url(utou_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="utou-trigger utou-be-ghost" href="<?php echo esc_url(utou_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
