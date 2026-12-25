<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="skpr-shellbox">
    <section class="skpr-unit skpr-restore">
        <p class="skpr-restore-passcode">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="skpr-restore-jumps">
            <a class="skpr-press" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="skpr-press skpr-with-ghost" href="<?php echo esc_url(skpr_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="skpr-press skpr-with-ghost" href="<?php echo esc_url(skpr_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
