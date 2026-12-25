<?php
defined('ABSPATH') || exit;
?>
<footer class="s136-ledge">
    <div class="s136-ledge-in">
        <div class="s136-ledge-about">
            <p><?php echo esc_html(S136_SITE['about']); ?></p>
            <small>Bảng này do ban biên tập tự giữ, không thuộc câu lạc bộ hay đơn vị tổ chức nào. © <?php echo esc_html(s136_time('Y')); ?></small>
        </div>
        <?php echo s136_foot_columns(); ?>
        <?php echo s136_nav('legal', 's136-ledge-legal', 'Chính sách'); ?>
    </div>
</footer>
