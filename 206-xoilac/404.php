<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="xlc-casing">
    <section class="xlc-compartment xlc-forgot">
        <p class="xlc-forgot-sixer">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="xlc-forgot-refs">
            <a class="xlc-press" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="xlc-press xlc-so-ghost" href="<?php echo esc_url(xlc_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="xlc-press xlc-so-ghost" href="<?php echo esc_url(xlc_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
