<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdhn-shellbox">
    <section class="bdhn-sheet bdhn-rescue">
        <p class="bdhn-rescue-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bdhn-rescue-pointers">
            <a class="bdhn-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bdhn-trigger bdhn-at-ghost" href="<?php echo esc_url(bdhn_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bdhn-trigger bdhn-at-ghost" href="<?php echo esc_url(bdhn_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
