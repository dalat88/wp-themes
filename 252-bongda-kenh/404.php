<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bzke-container">
    <section class="bzke-section bzke-missing">
        <p class="bzke-missing-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bzke-missing-anchors">
            <a class="bzke-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bzke-action bzke-so-ghost" href="<?php echo esc_url(bzke_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bzke-action bzke-so-ghost" href="<?php echo esc_url(bzke_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
