<?php
defined('ABSPATH') || exit;
?>
<footer class="s262-floor">
    <svg class="s262-floor-tiles" viewBox="0 0 1440 160" preserveAspectRatio="none" aria-hidden="true"><path d="M720-40L-900 160M720-40L-500 160M720-40L-120 160M720-40L240 160M720-40L560 160M720-40L880 160M720-40L1200 160M720-40L1560 160M720-40L1940 160M720-40L2340 160M0 8h1440M0 30h1440M0 64h1440M0 112h1440"/></svg>
    <div class="s262-floor-in">
        <div class="s262-floor-links"><?php echo s262_foot_columns(); ?></div>
        <div class="s262-floor-say">
            <p><?php echo esc_html(S262_SITE['about']); ?></p>
            <p>Đây là trang riêng của người xem bóng đá. Liên đoàn bóng đá châu Âu, ban tổ chức cúp và các câu lạc bộ không tham gia làm trang này.</p>
        </div>
        <?php echo s262_nav('legal', 's262-threshold', 'Chính sách'); ?>
        <p class="s262-floor-mark">© <?php echo esc_html(s262_time('Y') . ' ' . S262_SITE['brand']); ?></p>
    </div>
</footer>
