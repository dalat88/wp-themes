<?php
defined('ABSPATH') || exit;
?>
<footer class="s118-ground">
    <div class="s118-ground-in">
        <p class="s118-ground-name"><?php echo esc_html(S118_SITE['brand']); ?></p>
        <p class="s118-ground-say"><?php echo esc_html(S118_SITE['about']); ?></p>
        <div class="s118-ground-lines"><?php echo s118_foot_columns(); ?></div>
        <div class="s118-ground-end">
            <p>© <?php echo esc_html(s118_time('Y') . ' ' . S118_SITE['brand']); ?>. Ấn phẩm mạng độc lập, không phải cơ quan báo chí, không đại diện cho giải bóng đá Ý hay câu lạc bộ nào.</p>
            <?php echo s118_nav('legal', 's118-lawbox', 'Chính sách'); ?>
        </div>
    </div>
</footer>
