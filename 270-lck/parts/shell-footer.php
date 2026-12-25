<?php
defined('ABSPATH') || exit;
?>
<footer class="s183-floor">
    <p class="s183-floor-word" aria-hidden="true"><?php echo esc_html(S183_SITE['brand']); ?></p>
    <p class="s183-floor-about"><?php echo esc_html(S183_SITE['about']); ?></p>
    <div class="s183-floor-links"><?php echo s183_foot_columns(); ?></div>
    <div class="s183-floor-end">
        <?php echo s183_nav('legal', 's183-terms', 'Chính sách'); ?>
        <p>© <?php echo esc_html(s183_time('Y') . ' ' . S183_SITE['brand']); ?>. Trang độc lập của người xem Việt Nam, không phải trang của LCK, của nhà phát hành hay của đội tuyển nào.</p>
    </div>
</footer>
