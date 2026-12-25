<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="tlh-casing">
    <section class="tlh-section tlh-forgot">
        <p class="tlh-forgot-sixer">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="tlh-forgot-pointers">
            <a class="tlh-push" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="tlh-push tlh-as-ghost" href="<?php echo esc_url(tlh_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="tlh-push tlh-as-ghost" href="<?php echo esc_url(tlh_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
