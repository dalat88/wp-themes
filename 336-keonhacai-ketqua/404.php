<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="knkq-envelope">
    <section class="knkq-slab knkq-recover">
        <p class="knkq-recover-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="knkq-recover-pointers">
            <a class="knkq-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="knkq-control knkq-by-ghost" href="<?php echo esc_url(knkq_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="knkq-control knkq-by-ghost" href="<?php echo esc_url(knkq_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
