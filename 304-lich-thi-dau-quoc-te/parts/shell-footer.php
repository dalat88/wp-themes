<?php
defined('ABSPATH') || exit;
?>
<footer class="s114-sole">
    <div class="s114-envelope s114-sole-in">
        <div class="s114-sole-say">
            <?php echo s114_brand(); ?>
            <p><?php echo esc_html(S114_SITE['about']); ?></p>
            <p>Mã ba chữ của câu lạc bộ do trang tự rút gọn từ tên đội.</p>
        </div>
        <?php echo s114_foot_columns(); ?>
    </div>
    <div class="s114-envelope s114-sole-end">
        <?php echo s114_nav('legal', 's114-policy', 'Chính sách'); ?>
        <p>© <?php echo esc_html(s114_time('Y') . ' ' . S114_SITE['brand']); ?>. Trang thông tin độc lập, không liên kết với liên đoàn bóng đá, giải đấu, đội tuyển hay hãng bay nào.</p>
    </div>
</footer>
