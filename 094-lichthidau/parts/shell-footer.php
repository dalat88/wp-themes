<?php
defined('ABSPATH') || exit;
?>
<footer class="s212-bottomline">
    <div class="s212-bottomline-map">
        <?php echo s212_foot_columns(); ?>
        <?php echo s212_nav('legal', 's212-bottomline-col s212-lawful', 'Chính sách'); ?>
    </div>
    <div class="s212-bottomline-end">
        <?php echo s212_brand(); ?>
        <p><?php echo esc_html(S212_SITE['about']); ?> Đây là bảng tra cứu độc lập, không do ban tổ chức giải hay câu lạc bộ nào vận hành.</p>
        <p>© <?php echo esc_html(s212_time('Y') . ' ' . S212_SITE['brand']); ?></p>
    </div>
</footer>
