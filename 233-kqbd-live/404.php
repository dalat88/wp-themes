<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kql-envelope">
    <section class="kql-slab kql-resetkey">
        <p class="kql-resetkey-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="kql-resetkey-shortcuts">
            <a class="kql-press" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="kql-press kql-with-ghost" href="<?php echo esc_url(kql_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="kql-press kql-with-ghost" href="<?php echo esc_url(kql_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
