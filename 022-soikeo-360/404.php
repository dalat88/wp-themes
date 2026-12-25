<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="skts-casing">
    <section class="skts-slab skts-missing">
        <p class="skts-missing-passcode">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="skts-missing-urls">
            <a class="skts-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="skts-action skts-can-ghost" href="<?php echo esc_url(skts_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="skts-action skts-can-ghost" href="<?php echo esc_url(skts_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
