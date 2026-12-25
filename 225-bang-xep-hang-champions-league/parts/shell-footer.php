<?php
defined('ABSPATH') || exit;
?>
<footer class="s123-ground">
    <div class="s123-holder s123-ground-in">
        <p class="s123-ground-about"><?php echo esc_html(S123_SITE['about']); ?></p>
        <div class="s123-ground-cols"><?php echo s123_foot_columns(); ?></div>
        <?php echo s123_nav('legal', 's123-lawful', 'Chính sách'); ?>
        <p class="s123-ground-end">© <?php echo esc_html(s123_time('Y') . ' ' . S123_SITE['brand']); ?>. Trang độc lập, không thuộc UEFA, không đại diện cho câu lạc bộ nào trong 36 đội.</p>
    </div>
</footer>
