<?php
defined('ABSPATH') || exit;
?>
<footer class="s243-back">
    <div class="s243-back-plate">
        <div class="s243-back-name">
            <?php echo s243_brand(); ?>
            <p><?php echo esc_html(S243_SITE['about']); ?></p>
            <p>Máy chỉ hiện số liệu và clip nhúng từ YouTube. Trang tự làm, không thuộc đài truyền hình, giải đấu hay đội bóng nào.</p>
        </div>
        <?php echo s243_foot_columns(); ?>
        <div class="s243-back-end">
            <span><?php echo esc_html(S243_SITE['brand'] . ', ' . s243_time('Y')); ?></span>
            <?php echo s243_nav('legal', 's243-back-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
