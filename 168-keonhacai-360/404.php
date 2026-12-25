<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="knts-outer">
    <section class="knts-shelf knts-restore">
        <p class="knts-restore-sixer">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="knts-restore-jumps">
            <a class="knts-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="knts-control knts-at-ghost" href="<?php echo esc_url(knts_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="knts-control knts-at-ghost" href="<?php echo esc_url(knts_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
