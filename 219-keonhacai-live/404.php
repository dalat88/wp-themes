<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="knl-shellbox">
    <section class="knl-unit knl-recover">
        <p class="knl-recover-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="knl-recover-urls">
            <a class="knl-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="knl-control knl-as-ghost" href="<?php echo esc_url(knl_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="knl-control knl-as-ghost" href="<?php echo esc_url(knl_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
