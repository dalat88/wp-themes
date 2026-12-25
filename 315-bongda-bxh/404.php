<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdbh-outer">
    <section class="bdbh-section bdbh-missing">
        <p class="bdbh-missing-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bdbh-missing-refs">
            <a class="bdbh-button" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bdbh-button bdbh-can-ghost" href="<?php echo esc_url(bdbh_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bdbh-button bdbh-can-ghost" href="<?php echo esc_url(bdbh_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
