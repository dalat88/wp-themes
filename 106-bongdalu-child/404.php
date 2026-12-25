<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdl-shellbox">
    <section class="bdl-shelf bdl-resetkey">
        <p class="bdl-resetkey-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bdl-resetkey-pointers">
            <a class="bdl-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bdl-control bdl-has-ghost" href="<?php echo esc_url(bdl_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bdl-control bdl-has-ghost" href="<?php echo esc_url(bdl_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
