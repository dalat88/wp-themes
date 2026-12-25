<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdtv-container">
    <section class="bdtv-frame bdtv-rescue">
        <p class="bdtv-rescue-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bdtv-rescue-shortcuts">
            <a class="bdtv-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bdtv-trigger bdtv-st-ghost" href="<?php echo esc_url(bdtv_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bdtv-trigger bdtv-st-ghost" href="<?php echo esc_url(bdtv_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
