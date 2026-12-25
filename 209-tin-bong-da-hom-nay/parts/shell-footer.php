<?php
defined('ABSPATH') || exit;
?>
<footer class="s142-imprint">
    <div class="s142-casing">
        <p class="s142-imprint-name"><?php echo esc_html(S142_SITE['brand']); ?></p>
        <p class="s142-imprint-say"><?php echo esc_html(S142_SITE['about']); ?></p>
        <div class="s142-imprint-lists"><?php echo s142_foot_columns(); ?></div>
        <p class="s142-imprint-own">Ấn phẩm độc lập trên mạng. Không phải cơ quan ngôn luận của giải đấu, câu lạc bộ hay liên đoàn bóng đá nào. © <?php echo esc_html(s142_time('Y')); ?></p>
        <?php echo s142_nav('legal', 's142-imprint-legal', 'Điều lệ'); ?>
    </div>
</footer>
