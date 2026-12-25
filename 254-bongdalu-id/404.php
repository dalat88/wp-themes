<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="blu-envelope">
    <section class="blu-module blu-rescue">
        <p class="blu-rescue-passcode">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="blu-rescue-refs">
            <a class="blu-button" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="blu-button blu-be-ghost" href="<?php echo esc_url(blu_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="blu-button blu-be-ghost" href="<?php echo esc_url(blu_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
