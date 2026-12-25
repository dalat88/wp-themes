<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="tsk-outer">
    <section class="tsk-bay tsk-recover">
        <p class="tsk-recover-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="tsk-recover-jumps">
            <a class="tsk-push" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="tsk-push tsk-as-ghost" href="<?php echo esc_url(tsk_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="tsk-push tsk-as-ghost" href="<?php echo esc_url(tsk_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
