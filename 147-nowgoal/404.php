<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="nwg-shellbox">
    <section class="nwg-shelf nwg-recover">
        <p class="nwg-recover-sixer">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="nwg-recover-shortcuts">
            <a class="nwg-press" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="nwg-press nwg-be-ghost" href="<?php echo esc_url(nwg_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="nwg-press nwg-be-ghost" href="<?php echo esc_url(nwg_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
