<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="goar-holder">
    <section class="goar-shelf goar-resetkey">
        <p class="goar-resetkey-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="goar-resetkey-shortcuts">
            <a class="goar-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="goar-control goar-at-ghost" href="<?php echo esc_url(goar_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="goar-control goar-at-ghost" href="<?php echo esc_url(goar_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
