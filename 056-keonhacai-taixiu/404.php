<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="knou-container">
    <section class="knou-tray knou-resetkey">
        <p class="knou-resetkey-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="knou-resetkey-urls">
            <a class="knou-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="knou-control knou-at-ghost" href="<?php echo esc_url(knou_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="knou-control knou-at-ghost" href="<?php echo esc_url(knou_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
