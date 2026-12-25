<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="utra-holder">
    <section class="utra-block utra-rescue">
        <p class="utra-rescue-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="utra-rescue-jumps">
            <a class="utra-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="utra-control utra-when-ghost" href="<?php echo esc_url(utra_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="utra-control utra-when-ghost" href="<?php echo esc_url(utra_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
