<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="ft-casing">
    <section class="ft-sheet ft-resetkey">
        <p class="ft-resetkey-cipher">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="ft-resetkey-refs">
            <a class="ft-press" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="ft-press ft-may-ghost" href="<?php echo esc_url(ft_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="ft-press ft-may-ghost" href="<?php echo esc_url(ft_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
