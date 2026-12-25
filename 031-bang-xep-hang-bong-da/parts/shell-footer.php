<?php
defined('ABSPATH') || exit;
?>
<footer class="s121-tailend">
    <div class="s121-holder s121-tailend-steps">
        <div class="s121-tailend-about">
            <?php echo s121_brand(); ?>
            <p><?php echo esc_html(S121_SITE['about']); ?></p>
        </div>
        <?php echo s121_foot_columns(); ?>
    </div>
    <div class="s121-tailend-floor">
        <div class="s121-holder">
            <p>© <?php echo esc_html(s121_time('Y') . ' ' . S121_SITE['brand']); ?>. Trang tự dựng và vận hành độc lập, không phải trang của ban tổ chức giải hay câu lạc bộ nào có tên trong bảng.</p>
            <?php echo s121_nav('legal', 's121-terms', 'Chính sách'); ?>
        </div>
    </div>
</footer>
