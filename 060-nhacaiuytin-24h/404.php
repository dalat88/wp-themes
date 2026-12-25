<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="nch-container">
    <section class="nch-sheet nch-recover">
        <p class="nch-recover-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="nch-recover-anchors">
            <a class="nch-press" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="nch-press nch-be-ghost" href="<?php echo esc_url(nch_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="nch-press nch-be-ghost" href="<?php echo esc_url(nch_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
