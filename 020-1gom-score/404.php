<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gosc-envelope">
    <section class="gosc-unit gosc-rescue">
        <p class="gosc-rescue-sixer">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="gosc-rescue-shortcuts">
            <a class="gosc-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="gosc-control gosc-sta-ghost" href="<?php echo esc_url(gosc_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="gosc-control gosc-sta-ghost" href="<?php echo esc_url(gosc_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
