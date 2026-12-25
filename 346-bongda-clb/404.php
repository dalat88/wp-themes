<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bzcl-casing">
    <section class="bzcl-shelf bzcl-resetkey">
        <p class="bzcl-resetkey-figure">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bzcl-resetkey-pointers">
            <a class="bzcl-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bzcl-action bzcl-be-ghost" href="<?php echo esc_url(bzcl_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bzcl-action bzcl-be-ghost" href="<?php echo esc_url(bzcl_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
