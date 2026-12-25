<?php
defined('ABSPATH') || exit;
?>
<footer class="s201-tailend">
    <div class="s201-outer s201-tailend-in">
        <div class="s201-tailend-say">
            <p class="s201-tailend-name"><?php echo esc_html(S201_SITE['brand']); ?></p>
            <p><?php echo esc_html(S201_SITE['about']); ?></p>
        </div>
        <div class="s201-tailend-list"><?php echo s201_foot_columns(); ?></div>
    </div>
    <div class="s201-outer s201-tailend-end">
        <p>GoalScore hoạt động độc lập. Trang không thuộc giải đấu, câu lạc bộ hay liên đoàn nào.</p>
        <?php echo s201_nav('legal', 's201-lawbox', 'Chính sách'); ?>
    </div>
</footer>
