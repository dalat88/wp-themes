<?php
defined('ABSPATH') || exit;
?>
<footer class="s211-ground">
    <div class="s211-ground-note">
        <?php echo s211_brand(); ?>
        <p><?php echo esc_html(S211_SITE['about']); ?></p>
        <p>Tờ lịch do một nhóm độc lập làm. Trang không thuộc ban tổ chức giải, câu lạc bộ hay liên đoàn nào.</p>
    </div>
    <div class="s211-ground-lines">
        <?php echo s211_foot_columns(); ?>
    </div>
    <div class="s211-ground-end">
        <p>© <?php echo esc_html(s211_time('Y') . ' ' . S211_SITE['brand']); ?></p>
        <?php echo s211_nav('legal', 's211-terms', 'Chính sách'); ?>
    </div>
</footer>
