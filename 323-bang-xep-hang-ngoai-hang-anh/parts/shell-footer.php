<?php
defined('ABSPATH') || exit;
?>
<footer class="s122-basement">
    <div class="s122-basement-cols"><?php echo s122_foot_columns(); ?></div>
    <div class="s122-basement-base">
        <p class="s122-basement-about"><?php echo esc_html(S122_SITE['about']); ?></p>
        <p>© <?php echo esc_html(s122_time('Y') . ' ' . S122_SITE['brand']); ?>. Trang này không do Premier League hay câu lạc bộ nào trong hai mươi đội lập ra.</p>
        <?php echo s122_nav('legal', 's122-terms', 'Chính sách'); ?>
    </div>
</footer>
