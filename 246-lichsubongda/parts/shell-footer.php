<?php
defined('ABSPATH') || exit;
?>
<footer class="s300-sole">
    <div class="s300-rod"></div>
    <div class="s300-outer s300-sole-in">
        <div class="s300-sole-say">
            <p><?php echo esc_html(S300_SITE['about']); ?></p>
            <p>Cuộn niên biểu này do người yêu bóng đá chép lại, không phải tài liệu của FIFA, UEFA hay bảo tàng nào.</p>
        </div>
        <?php echo s300_foot_columns(); ?>
    </div>
    <div class="s300-outer s300-sole-end">
        <p>© <?php echo esc_html(s300_time('Y') . ' ' . S300_SITE['brand']); ?></p>
        <?php echo s300_nav('legal', 's300-notices', 'Chính sách'); ?>
    </div>
</footer>
