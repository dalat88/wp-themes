<?php
defined('ABSPATH') || exit;
?>
<footer class="s291-bottomline">
    <div class="s291-bottomline-in">
        <div class="s291-bottomline-about">
            <?php echo s291_brand(); ?>
            <p><?php echo esc_html(S291_SITE['about']); ?></p>
            <p>Trang do người xem bóng trong nước tự làm, không thuộc liên đoàn, ban tổ chức giải hay câu lạc bộ nào. Bản đồ chỉ vẽ giản lược để định hướng.</p>
        </div>
        <div class="s291-bottomline-signs">
            <?php echo s291_foot_columns(); ?>
        </div>
    </div>
    <div class="s291-bottomline-end">
        <p>© <?php echo esc_html(s291_time('Y') . ' ' . S291_SITE['brand']); ?></p>
        <?php echo s291_nav('legal', 's291-terms', 'Chính sách'); ?>
    </div>
</footer>
