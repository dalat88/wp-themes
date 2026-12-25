<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="xlt-holder">
    <section class="xlt-shelf xlt-resetkey">
        <p class="xlt-resetkey-sixer">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="xlt-resetkey-pointers">
            <a class="xlt-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="xlt-trigger xlt-by-ghost" href="<?php echo esc_url(xlt_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="xlt-trigger xlt-by-ghost" href="<?php echo esc_url(xlt_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
