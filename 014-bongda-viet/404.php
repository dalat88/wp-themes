<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdvn-shellbox">
    <section class="bdvn-slab bdvn-resetkey">
        <p class="bdvn-resetkey-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bdvn-resetkey-jumps">
            <a class="bdvn-trigger" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bdvn-trigger bdvn-has-ghost" href="<?php echo esc_url(bdvn_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bdvn-trigger bdvn-has-ghost" href="<?php echo esc_url(bdvn_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
