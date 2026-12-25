<?php
defined('ABSPATH') || exit;
?>
<footer class="s213-bedrock">
    <div class="s213-outer">
        <p class="s213-bedrock-say"><?php echo esc_html(S213_SITE['about']); ?></p>
        <div class="s213-bedrock-cols"><?php echo s213_foot_columns(); ?></div>
        <div class="s213-bedrock-end">
            <p>© <?php echo esc_html(s213_time('Y') . ' ' . S213_SITE['brand']); ?>. Một trang lịch độc lập, không đại diện cho giải đấu hay đội bóng nào.</p>
            <?php echo s213_nav('legal', 's213-terms', 'Chính sách'); ?>
        </div>
    </div>
</footer>
