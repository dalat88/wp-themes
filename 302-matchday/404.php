<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="md-envelope">
    <section class="md-frame md-restore">
        <p class="md-restore-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="md-restore-refs">
            <a class="md-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="md-control md-at-ghost" href="<?php echo esc_url(md_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="md-control md-at-ghost" href="<?php echo esc_url(md_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
