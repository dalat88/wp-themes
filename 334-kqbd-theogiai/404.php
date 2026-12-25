<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kztg-shellbox">
    <section class="kztg-pane kztg-restore">
        <p class="kztg-restore-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="kztg-restore-shortcuts">
            <a class="kztg-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="kztg-trigger kztg-as-ghost" href="<?php echo esc_url(kztg_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="kztg-trigger kztg-as-ghost" href="<?php echo esc_url(kztg_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
