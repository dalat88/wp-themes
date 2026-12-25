<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kbo-shellbox">
    <section class="kbo-unit kbo-resetkey">
        <p class="kbo-resetkey-figure">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="kbo-resetkey-refs">
            <a class="kbo-push" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="kbo-push kbo-at-ghost" href="<?php echo esc_url(kbo_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="kbo-push kbo-at-ghost" href="<?php echo esc_url(kbo_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
