<?php
defined('ABSPATH') || exit;
?>
<footer class="s194-back">
    <div class="s194-holder s194-back-in">
        <div class="s194-back-name">
            <p><?php echo esc_html(S194_SITE['brand']); ?></p>
            <span><?php echo esc_html(S194_SITE['about']); ?></span>
        </div>
        <?php echo s194_foot_columns(); ?>
    </div>
    <div class="s194-holder s194-back-end">
        <p>Bản tra cứu do tư nhân tự làm, không phải danh mục của liên đoàn, ban tổ chức giải hay câu lạc bộ.</p>
        <?php echo s194_nav('legal', 's194-back-legal', 'Chính sách'); ?>
    </div>
</footer>
