<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="utgd-container">
    <section class="utgd-slab utgd-rescue">
        <p class="utgd-rescue-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="utgd-rescue-refs">
            <a class="utgd-button" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="utgd-button utgd-sta-ghost" href="<?php echo esc_url(utgd_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="utgd-button utgd-sta-ghost" href="<?php echo esc_url(utgd_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
