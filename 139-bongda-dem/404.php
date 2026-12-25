<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="bzde-envelope">
    <section class="bzde-compartment bzde-rescue">
        <p class="bzde-rescue-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="bzde-rescue-jumps">
            <a class="bzde-control" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="bzde-control bzde-so-ghost" href="<?php echo esc_url(bzde_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="bzde-control bzde-so-ghost" href="<?php echo esc_url(bzde_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
