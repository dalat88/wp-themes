<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bds-holder">
    <section class="bds-pane bds-recover">
        <p class="bds-recover-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bds-recover-anchors">
            <a class="bds-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bds-control bds-be-ghost" href="<?php echo esc_url(bds_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bds-control bds-be-ghost" href="<?php echo esc_url(bds_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
