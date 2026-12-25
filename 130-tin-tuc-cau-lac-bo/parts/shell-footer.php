<?php
defined('ABSPATH') || exit;
?>
<footer class="s148-hearth">
    <div class="s148-outer">
        <div class="s148-hearth-say">
            <p><?php echo esc_html(S148_SITE['about']); ?></p>
            <?php echo s148_search_form('Tìm theo tên bài'); ?>
        </div>
        <div class="s148-hearth-rooms"><?php echo s148_foot_columns(); ?></div>
        <div class="s148-hearth-end">
            <p>Đây là trang độc lập, không phải tiếng nói của đội bóng nào có huy hiệu treo ở đây. © <?php echo esc_html(s148_time('Y') . ' ' . S148_SITE['brand']); ?></p>
            <?php echo s148_nav('legal', 's148-hearth-legal', 'Nội quy'); ?>
        </div>
    </div>
</footer>
