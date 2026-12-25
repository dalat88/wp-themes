<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="tll-holder">
    <section class="tll-slab tll-rescue">
        <p class="tll-rescue-pin">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="tll-rescue-refs">
            <a class="tll-push" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="tll-push tll-as-ghost" href="<?php echo esc_url(tll_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="tll-push tll-as-ghost" href="<?php echo esc_url(tll_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
