<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kzsa-envelope">
    <section class="kzsa-block kzsa-restore">
        <p class="kzsa-restore-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="kzsa-restore-urls">
            <a class="kzsa-button" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="kzsa-button kzsa-so-ghost" href="<?php echo esc_url(kzsa_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="kzsa-button kzsa-so-ghost" href="<?php echo esc_url(kzsa_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
