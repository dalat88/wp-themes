<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kbl-shellbox">
    <section class="kbl-tray kbl-rescue">
        <p class="kbl-rescue-figure">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="kbl-rescue-shortcuts">
            <a class="kbl-push" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="kbl-push kbl-so-ghost" href="<?php echo esc_url(kbl_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="kbl-push kbl-so-ghost" href="<?php echo esc_url(kbl_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
