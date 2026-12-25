<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bzqg-casing">
    <section class="bzqg-section bzqg-missing">
        <p class="bzqg-missing-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bzqg-missing-jumps">
            <a class="bzqg-push" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bzqg-push bzqg-has-ghost" href="<?php echo esc_url(bzqg_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bzqg-push bzqg-has-ghost" href="<?php echo esc_url(bzqg_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
