<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gotv-container">
    <section class="gotv-bay gotv-restore">
        <p class="gotv-restore-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="gotv-restore-refs">
            <a class="gotv-press" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="gotv-press gotv-as-ghost" href="<?php echo esc_url(gotv_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="gotv-press gotv-as-ghost" href="<?php echo esc_url(gotv_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
