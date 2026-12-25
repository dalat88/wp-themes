<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="ncb-holder">
    <section class="ncb-unit ncb-resetkey">
        <p class="ncb-resetkey-sixer">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="ncb-resetkey-urls">
            <a class="ncb-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="ncb-trigger ncb-so-ghost" href="<?php echo esc_url(ncb_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="ncb-trigger ncb-so-ghost" href="<?php echo esc_url(ncb_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
