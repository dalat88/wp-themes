<?php
defined('ABSPATH') || exit;
get_header();
?>
<div class="gohu-casing">
    <section class="gohu-unit gohu-restore">
        <p class="gohu-restore-sixer">404</p>
        <h2>Không tìm thấy trang</h2>
        <p>Đường dẫn có thể đã thay đổi hoặc trận đấu/giải đấu không tồn tại.</p>
        <p class="gohu-restore-anchors">
            <a class="gohu-push" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a>
            <a class="gohu-push gohu-has-ghost" href="<?php echo esc_url(gohu_url('fixtures')); ?>">Lịch thi đấu</a>
            <a class="gohu-push gohu-has-ghost" href="<?php echo esc_url(gohu_url('leagues')); ?>">Giải đấu</a>
        </p>
        <?php get_search_form(); ?>
    </section>
</div>
<?php
get_footer();
