<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="knah-holder">
    <section class="knah-shelf knah-forgot">
        <p class="knah-forgot-sixer">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="knah-forgot-shortcuts">
            <a class="knah-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="knah-control knah-st-ghost" href="<?php echo esc_url(knah_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="knah-control knah-st-ghost" href="<?php echo esc_url(knah_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
