<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="tyl-container">
    <section class="tyl-frame tyl-resetkey">
        <p class="tyl-resetkey-figure">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="tyl-resetkey-anchors">
            <a class="tyl-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="tyl-action tyl-st-ghost" href="<?php echo esc_url(tyl_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="tyl-action tyl-st-ghost" href="<?php echo esc_url(tyl_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
