<?php
defined('ABSPATH') || exit;
?>
<footer class="s203-tailend">
    <div class="s203-tailend-strap">
        <p class="s203-tailend-about"><?php echo esc_html(S203_SITE['about']); ?></p>
        <div class="s203-tailend-cols"><?php echo s203_foot_columns(); ?></div>
        <?php echo s203_nav('legal', 's203-lawbox', 'Chính sách'); ?>
        <p class="s203-tailend-own">BongDa24h hoạt động độc lập, không gắn với câu lạc bộ, giải đấu hay đài truyền hình nào.</p>
    </div>
</footer>
