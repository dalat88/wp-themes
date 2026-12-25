<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kzna-container">
    <section class="kzna-shelf kzna-rescue">
        <p class="kzna-rescue-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="kzna-rescue-anchors">
            <a class="kzna-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="kzna-action kzna-st-ghost" href="<?php echo esc_url(kzna_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="kzna-action kzna-st-ghost" href="<?php echo esc_url(kzna_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
