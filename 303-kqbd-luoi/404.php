<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kzlu-envelope">
    <section class="kzlu-sheet kzlu-rescue">
        <p class="kzlu-rescue-sixer">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="kzlu-rescue-pointers">
            <a class="kzlu-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="kzlu-action kzlu-with-ghost" href="<?php echo esc_url(kzlu_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="kzlu-action kzlu-with-ghost" href="<?php echo esc_url(kzlu_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
