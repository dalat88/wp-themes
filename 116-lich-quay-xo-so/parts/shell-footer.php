<?php
defined('ABSPATH') || exit;
?>
<footer class="s168-ground">
    <div class="s168-holder s168-ground-in">
        <div class="s168-ground-month"><?php echo s168_month(); ?></div>
        <div class="s168-ground-right">
            <p class="s168-ground-about"><?php echo esc_html(S168_SITE['about']); ?></p>
            <div class="s168-ground-cols"><?php echo s168_foot_columns(); ?></div>
        </div>
    </div>
    <div class="s168-ground-end">
        <div class="s168-holder">
            <?php echo s168_nav('legal', 's168-policy', 'Chính sách'); ?>
            <p><?php echo esc_html(S168_SITE['brand'] . ' ' . s168_time('Y')); ?>. Người làm lịch này không thuộc công ty xổ số kiến thiết nào và không thuộc Vietlott.</p>
        </div>
    </div>
</footer>
