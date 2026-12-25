<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kngd-outer">
    <section class="kngd-unit kngd-missing">
        <p class="kngd-missing-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="kngd-missing-urls">
            <a class="kngd-button" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="kngd-button kngd-so-ghost" href="<?php echo esc_url(kngd_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="kngd-button kngd-so-ghost" href="<?php echo esc_url(kngd_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
