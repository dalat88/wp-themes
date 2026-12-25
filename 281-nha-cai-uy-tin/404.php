<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="nct-envelope">
    <section class="nct-module nct-restore">
        <p class="nct-restore-figure">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="nct-restore-shortcuts">
            <a class="nct-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="nct-action nct-can-ghost" href="<?php echo esc_url(nct_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="nct-action nct-can-ghost" href="<?php echo esc_url(nct_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
