<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kzho-container">
    <section class="kzho-pane kzho-recover">
        <p class="kzho-recover-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="kzho-recover-pointers">
            <a class="kzho-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="kzho-control kzho-by-ghost" href="<?php echo esc_url(kzho_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="kzho-control kzho-by-ghost" href="<?php echo esc_url(kzho_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
