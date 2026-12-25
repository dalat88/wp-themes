<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="kqb-shellbox">
    <section class="kqb-shelf kqb-resetkey">
        <p class="kqb-resetkey-sixer">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="kqb-resetkey-refs">
            <a class="kqb-action" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="kqb-action kqb-sta-ghost" href="<?php echo esc_url(kqb_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="kqb-action kqb-sta-ghost" href="<?php echo esc_url(kqb_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
