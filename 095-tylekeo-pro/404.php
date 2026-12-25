<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="tlp-container">
    <section class="tlp-pane tlp-forgot">
        <p class="tlp-forgot-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="tlp-forgot-anchors">
            <a class="tlp-push" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="tlp-push tlp-so-ghost" href="<?php echo esc_url(tlp_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="tlp-push tlp-so-ghost" href="<?php echo esc_url(tlp_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
