<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gml-container">
    <section class="gml-pane gml-missing">
        <p class="gml-missing-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="gml-missing-pointers">
            <a class="gml-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="gml-action gml-at-ghost" href="<?php echo esc_url(gml_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="gml-action gml-at-ghost" href="<?php echo esc_url(gml_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
