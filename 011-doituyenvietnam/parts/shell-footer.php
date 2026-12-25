<?php
defined('ABSPATH') || exit;
?>
<footer class="s292-closing">
    <div class="s292-envelope">
        <div class="s292-closing-head">
            <?php echo s292_brand(); ?>
            <p><?php echo esc_html(S292_SITE['about']); ?></p>
        </div>
        <?php echo s292_foot_columns(); ?>
        <div class="s292-closing-end">
            <p>Trang do cổ động viên lập ra, không phải trang của liên đoàn hay ban huấn luyện, và không đại diện cho đội tuyển. © <?php echo esc_html(s292_time('Y')); ?></p>
            <?php echo s292_nav('legal', 's292-policy', 'Chính sách'); ?>
        </div>
    </div>
</footer>
