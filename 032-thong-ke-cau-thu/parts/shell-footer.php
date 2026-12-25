<?php
defined('ABSPATH') || exit;
?>
<footer class="s127-pack">
    <div class="s127-pack-in">
        <div class="s127-pack-face">
            <p class="s127-pack-name"><?php echo esc_html(S127_SITE['brand']); ?></p>
            <p><?php echo esc_html(S127_SITE['about']); ?></p>
        </div>
        <div class="s127-pack-cols"><?php echo s127_foot_columns(); ?></div>
        <?php echo s127_nav('legal', 's127-pack-legal', 'Chính sách'); ?>
        <p class="s127-pack-note">Không phải sản phẩm của cầu thủ, câu lạc bộ hay hãng thẻ bài nào. Bản in năm <?php echo esc_html(s127_time('Y')); ?>.</p>
    </div>
</footer>
