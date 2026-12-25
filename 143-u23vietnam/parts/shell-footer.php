<?php
defined('ABSPATH') || exit;
?>
<footer class="s293-sole">
    <div class="s293-outer s293-sole-in">
        <div class="s293-tagtext">
            <?php echo s293_brand(); ?>
            <p><?php echo esc_html(S293_SITE['about']); ?></p>
            <p>Người làm: một nhóm cổ động viên, không thuộc liên đoàn, đội tuyển hay trường học nào.</p>
        </div>
        <div class="s293-sole-links">
            <?php echo s293_foot_columns(); ?>
        </div>
    </div>
    <div class="s293-outer s293-sole-end">
        <p>© <?php echo esc_html(s293_time('Y') . ' ' . S293_SITE['brand']); ?></p>
        <?php echo s293_nav('legal', 's293-terms', 'Chính sách'); ?>
    </div>
</footer>
