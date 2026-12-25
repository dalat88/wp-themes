<?php
defined('ABSPATH') || exit;
?>
<footer class="s193-sink">
    <div class="s193-holder">
        <div class="s193-sink-hub">
            <?php echo s193_brand(); ?>
            <p><?php echo esc_html(S193_SITE['about']); ?></p>
        </div>
        <div class="s193-sink-out">
            <?php echo s193_foot_columns(); ?>
        </div>
        <div class="s193-sink-end">
            <p>Trang tự vận hành, không có liên hệ với giải đấu, câu lạc bộ hay đơn vị phát sóng nào.</p>
            <?php echo s193_nav('legal', 's193-sink-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
