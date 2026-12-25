<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gom-shellbox">
    <section class="gom-unit gom-recover">
        <p class="gom-recover-sixer">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="gom-recover-refs">
            <a class="gom-press" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="gom-press gom-as-ghost" href="<?php echo esc_url(gom_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="gom-press gom-as-ghost" href="<?php echo esc_url(gom_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
