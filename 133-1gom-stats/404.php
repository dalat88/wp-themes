<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gost-outer">
    <section class="gost-unit gost-restore">
        <p class="gost-restore-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="gost-restore-refs">
            <a class="gost-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="gost-trigger gost-may-ghost" href="<?php echo esc_url(gost_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="gost-trigger gost-may-ghost" href="<?php echo esc_url(gost_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
