<?php
defined('ABSPATH') || exit;
?>
<footer class="s283-finish">
    <div class="s283-finish-in">
        <div class="s283-finish-say">
            <?php echo s283_brand(); ?>
            <p><?php echo esc_html(S283_SITE['about']); ?></p>
            <p class="s283-finish-free"><?php echo esc_html(S283_SITE['brand']); ?> chỉ đếm bàn. Trang không thuộc ban tổ chức giải, câu lạc bộ, công ty xổ số hay nhà phát hành nào và không trao danh hiệu.</p>
        </div>
        <?php echo s283_foot_columns(); ?>
        <?php echo s283_nav('legal', 's283-finish-legal', 'Chính sách'); ?>
    </div>
</footer>
