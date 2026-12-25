<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="ncu-shellbox">
    <section class="ncu-block ncu-rescue">
        <p class="ncu-rescue-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="ncu-rescue-refs">
            <a class="ncu-push" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="ncu-push ncu-at-ghost" href="<?php echo esc_url(ncu_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="ncu-push ncu-at-ghost" href="<?php echo esc_url(ncu_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
