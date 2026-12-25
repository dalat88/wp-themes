<?php
defined('ABSPATH') || exit;
?>
<footer class="s299-basement">
    <div class="s299-holder s299-basement-in">
        <div class="s299-basement-links"><?php echo s299_foot_columns(); ?></div>
        <div class="s299-basement-about">
            <?php echo s299_brand(); ?>
            <p><?php echo esc_html(S299_SITE['about']); ?></p>
            <p>Bảng này của người xem bóng đá tự vẽ, không phải giáo án của đội bóng hay huấn luyện viên nào.</p>
        </div>
    </div>
    <div class="s299-holder s299-basement-end">
        <p>© <?php echo esc_html(s299_time('Y') . ' ' . S299_SITE['brand']); ?></p>
        <?php echo s299_nav('legal', 's299-rules', 'Chính sách'); ?>
    </div>
</footer>
