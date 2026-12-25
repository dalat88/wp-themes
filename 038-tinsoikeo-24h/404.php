<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="tsh-holder">
    <section class="tsh-compartment tsh-forgot">
        <p class="tsh-forgot-figure">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="tsh-forgot-anchors">
            <a class="tsh-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="tsh-control tsh-at-ghost" href="<?php echo esc_url(tsh_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="tsh-control tsh-at-ghost" href="<?php echo esc_url(tsh_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
