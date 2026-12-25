<?php
defined('ABSPATH') || exit;
?>
<footer class="s286-ground">
    <?php echo s286_tower_street(); ?>
    <div class="s286-ground-in">
        <div class="s286-ground-about">
            <p><?php echo esc_html(S286_SITE['about']); ?></p>
            <p><?php echo esc_html(S286_SITE['brand']); ?> dựng toà tháp từ số liệu công khai, không thuộc liên đoàn, ban tổ chức giải, câu lạc bộ, công ty xổ số hay nhà phát hành nào.</p>
        </div>
        <?php echo s286_foot_columns(); ?>
        <?php echo s286_nav('legal', 's286-ground-legal', 'Chính sách'); ?>
    </div>
</footer>
