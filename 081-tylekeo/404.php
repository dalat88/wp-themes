<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="tlk-holder">
    <section class="tlk-tray tlk-restore">
        <p class="tlk-restore-passcode">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="tlk-restore-shortcuts">
            <a class="tlk-button" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="tlk-button tlk-be-ghost" href="<?php echo esc_url(tlk_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="tlk-button tlk-be-ghost" href="<?php echo esc_url(tlk_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
