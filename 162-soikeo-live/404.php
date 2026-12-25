<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="sklv-outer">
    <section class="sklv-block sklv-forgot">
        <p class="sklv-forgot-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="sklv-forgot-pointers">
            <a class="sklv-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="sklv-action sklv-at-ghost" href="<?php echo esc_url(sklv_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="sklv-action sklv-at-ghost" href="<?php echo esc_url(sklv_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
