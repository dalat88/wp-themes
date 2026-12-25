<?php
defined('ABSPATH') || exit;
?>
<footer class="s167-sole">
    <div class="s167-sole-strip" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
    <div class="s167-shellbox">
        <div class="s167-sole-grid">
            <p class="s167-sole-about"><?php echo esc_html(S167_SITE['about']); ?></p>
            <div class="s167-sole-links"><?php echo s167_foot_columns(); ?></div>
        </div>
        <div class="s167-sole-end">
            <p><?php echo esc_html(S167_SITE['brand'] . ', ' . s167_time('Y')); ?>. Đây không phải trang của Vietlott. Tên các loại vé chỉ dùng để gọi đúng trò chơi.</p>
            <?php echo s167_nav('legal', 's167-lawful', 'Chính sách'); ?>
        </div>
    </div>
</footer>
