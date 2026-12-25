<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kzng-casing">
    <section class="kzng-sheet kzng-forgot">
        <p class="kzng-forgot-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="kzng-forgot-refs">
            <a class="kzng-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="kzng-control kzng-be-ghost" href="<?php echo esc_url(kzng_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="kzng-control kzng-be-ghost" href="<?php echo esc_url(kzng_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
