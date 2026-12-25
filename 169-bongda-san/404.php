<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bzsa-envelope">
    <section class="bzsa-block bzsa-recover">
        <p class="bzsa-recover-sixer">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bzsa-recover-pointers">
            <a class="bzsa-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bzsa-control bzsa-st-ghost" href="<?php echo esc_url(bzsa_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bzsa-control bzsa-st-ghost" href="<?php echo esc_url(bzsa_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
