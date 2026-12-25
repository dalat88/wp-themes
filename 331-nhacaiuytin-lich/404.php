<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="utli-casing">
    <section class="utli-slab utli-missing">
        <p class="utli-missing-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="utli-missing-shortcuts">
            <a class="utli-push" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="utli-push utli-may-ghost" href="<?php echo esc_url(utli_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="utli-push utli-may-ghost" href="<?php echo esc_url(utli_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
