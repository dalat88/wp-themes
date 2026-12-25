<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="utts-envelope">
    <section class="utts-slab utts-rescue">
        <p class="utts-rescue-digits">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="utts-rescue-jumps">
            <a class="utts-press" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="utts-press utts-at-ghost" href="<?php echo esc_url(utts_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="utts-press utts-at-ghost" href="<?php echo esc_url(utts_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
