<?php
defined('ABSPATH') || exit;
?>
</div>
<footer class="s191-base">
    <div class="s191-holder">
        <div class="s191-base-drawers">
            <?php echo s191_foot_columns(); ?>
        </div>
        <div class="s191-base-end">
            <?php echo s191_brand(); ?>
            <p><?php echo esc_html(S191_SITE['about']); ?> Đây là kho tra cứu độc lập, không trực thuộc ban tổ chức giải hay câu lạc bộ nào. © <?php echo esc_html(s191_time('Y')); ?></p>
            <?php echo s191_nav('legal', 's191-base-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
