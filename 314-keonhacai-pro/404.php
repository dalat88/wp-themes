<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="knp-holder">
    <section class="knp-section knp-rescue">
        <p class="knp-rescue-passcode">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="knp-rescue-anchors">
            <a class="knp-push" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="knp-push knp-has-ghost" href="<?php echo esc_url(knp_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="knp-push knp-has-ghost" href="<?php echo esc_url(knp_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
