<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="knmw-outer">
    <section class="knmw-slab knmw-recover">
        <p class="knmw-recover-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="knmw-recover-jumps">
            <a class="knmw-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="knmw-control knmw-so-ghost" href="<?php echo esc_url(knmw_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="knmw-control knmw-so-ghost" href="<?php echo esc_url(knmw_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
