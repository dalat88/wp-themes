<?php
defined('ABSPATH') || exit;
?>
<footer class="s111-bedrock">
    <div class="s111-bedrock-say">
        <p class="s111-bedrock-brand"><?php echo esc_html(S111_SITE['brand']); ?></p>
        <p><?php echo esc_html(S111_SITE['about']); ?></p>
    </div>
    <div class="s111-bedrock-cols"><?php echo s111_foot_columns(); ?></div>
    <div class="s111-bedrock-end">
        <p>© <?php echo esc_html(s111_time('Y') . ' ' . S111_SITE['brand']); ?>. Trang tự làm và độc lập. Không ban tổ chức giải, liên đoàn hay câu lạc bộ nào đứng sau cuốn lịch này.</p>
        <?php echo s111_nav('legal', 's111-terms', 'Chính sách'); ?>
    </div>
</footer>
