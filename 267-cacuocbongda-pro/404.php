<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="ccp-holder">
    <section class="ccp-section ccp-missing">
        <p class="ccp-missing-passcode">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="ccp-missing-anchors">
            <a class="ccp-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="ccp-action ccp-sta-ghost" href="<?php echo esc_url(ccp_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="ccp-action ccp-sta-ghost" href="<?php echo esc_url(ccp_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
