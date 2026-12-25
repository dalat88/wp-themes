<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kni-envelope">
    <section class="kni-pane kni-recover">
        <p class="kni-recover-passcode">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="kni-recover-jumps">
            <a class="kni-button" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="kni-button kni-so-ghost" href="<?php echo esc_url(kni_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="kni-button kni-so-ghost" href="<?php echo esc_url(kni_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
