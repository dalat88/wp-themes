<?php
defined('ABSPATH') || exit;
?>
<footer class="s251-imprint">
    <div class="s251-imprint-in">
        <div class="s251-imprint-own">
            <?php echo s251_brand(); ?>
            <p><?php echo esc_html(S251_SITE['about']); ?></p>
        </div>
        <?php echo s251_foot_columns(); ?>
        <div class="s251-imprint-note">
            <p>Tờ báo số liệu độc lập. Không thuộc giải đấu, câu lạc bộ, liên đoàn, công ty xổ số hay nhà phát hành nào.</p>
            <?php echo s251_nav('legal', 's251-imprint-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
