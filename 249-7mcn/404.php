<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="mcn-envelope">
    <section class="mcn-frame mcn-missing">
        <p class="mcn-missing-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="mcn-missing-shortcuts">
            <a class="mcn-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="mcn-action mcn-by-ghost" href="<?php echo esc_url(mcn_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="mcn-action mcn-by-ghost" href="<?php echo esc_url(mcn_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
