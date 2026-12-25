<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gokq-casing">
    <section class="gokq-bay gokq-missing">
        <p class="gokq-missing-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="gokq-missing-urls">
            <a class="gokq-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="gokq-trigger gokq-so-ghost" href="<?php echo esc_url(gokq_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="gokq-trigger gokq-so-ghost" href="<?php echo esc_url(gokq_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
