<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="ps-holder">
    <section class="ps-slab ps-recover">
        <p class="ps-recover-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="ps-recover-urls">
            <a class="ps-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="ps-control ps-may-ghost" href="<?php echo esc_url(ps_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="ps-control ps-may-ghost" href="<?php echo esc_url(ps_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
