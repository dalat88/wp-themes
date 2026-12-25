<?php
defined('ABSPATH') || exit;
?>
<footer class="s202-sole">
    <p class="s202-sole-about"><?php echo esc_html(S202_SITE['about']); ?></p>
    <div class="s202-sole-cols"><?php echo s202_foot_columns(); ?></div>
    <div class="s202-sole-end">
        <p>LiveScore VN là trang độc lập, không thuộc ban tổ chức giải hay câu lạc bộ nào.</p>
        <?php echo s202_nav('legal', 's202-lawbox', 'Chính sách'); ?>
    </div>
</footer>
