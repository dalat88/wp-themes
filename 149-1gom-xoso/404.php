<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="goxs-shellbox">
    <section class="goxs-slab goxs-rescue">
        <p class="goxs-rescue-passcode">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="goxs-rescue-anchors">
            <a class="goxs-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="goxs-trigger goxs-at-ghost" href="<?php echo esc_url(goxs_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="goxs-trigger goxs-at-ghost" href="<?php echo esc_url(goxs_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
