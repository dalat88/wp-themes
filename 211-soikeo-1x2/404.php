<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="skmw-shellbox">
    <section class="skmw-frame skmw-rescue">
        <p class="skmw-rescue-passcode">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="skmw-rescue-pointers">
            <a class="skmw-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="skmw-trigger skmw-sta-ghost" href="<?php echo esc_url(skmw_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="skmw-trigger skmw-sta-ghost" href="<?php echo esc_url(skmw_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
