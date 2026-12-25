<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="skli-envelope">
    <section class="skli-tray skli-recover">
        <p class="skli-recover-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="skli-recover-pointers">
            <a class="skli-press" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="skli-press skli-has-ghost" href="<?php echo esc_url(skli_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="skli-press skli-has-ghost" href="<?php echo esc_url(skli_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
