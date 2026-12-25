<?php
defined('ABSPATH') || exit;
?>
<footer class="s139-goalmouth">
    <div class="s139-outer s139-goalmouth-in">
        <div class="s139-goalmouth-net">
            <p><?php echo esc_html(S139_SITE['about']); ?></p>
            <small>Đây là trang tra cứu độc lập. Đội hình thuộc về các câu lạc bộ và ban tổ chức giải. © <?php echo esc_html(s139_time('Y')); ?></small>
        </div>
        <?php echo s139_foot_columns(); ?>
        <?php echo s139_nav('legal', 's139-goalmouth-legal', 'Chính sách'); ?>
    </div>
</footer>
