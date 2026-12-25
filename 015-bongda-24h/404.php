<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdhh-shellbox">
    <section class="bdhh-block bdhh-resetkey">
        <p class="bdhh-resetkey-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bdhh-resetkey-pointers">
            <a class="bdhh-button" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bdhh-button bdhh-at-ghost" href="<?php echo esc_url(bdhh_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bdhh-button bdhh-at-ghost" href="<?php echo esc_url(bdhh_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
