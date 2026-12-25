<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bdkq-casing">
    <section class="bdkq-shelf bdkq-rescue">
        <p class="bdkq-rescue-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bdkq-rescue-anchors">
            <a class="bdkq-press" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bdkq-press bdkq-be-ghost" href="<?php echo esc_url(bdkq_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bdkq-press bdkq-be-ghost" href="<?php echo esc_url(bdkq_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
