<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdp-holder">
    <section class="bdp-compartment bdp-recover">
        <p class="bdp-recover-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bdp-recover-urls">
            <a class="bdp-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bdp-control bdp-by-ghost" href="<?php echo esc_url(bdp_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bdp-control bdp-by-ghost" href="<?php echo esc_url(bdp_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
