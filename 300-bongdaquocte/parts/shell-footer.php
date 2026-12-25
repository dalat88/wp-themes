<?php
defined('ABSPATH') || exit;
?>
<footer class="s258-night">
    <div class="s258-night-in">
        <div class="s258-night-own">
            <?php echo s258_brand(); ?>
            <p><?php echo esc_html(S258_SITE['about']); ?></p>
            <p>Trang thông tin riêng, không có quan hệ với FIFA, các liên đoàn châu lục, câu lạc bộ hay đơn vị tổ chức xổ số.</p>
            <?php echo s258_nav('legal', 's258-night-legal', 'Chính sách'); ?>
        </div>
        <?php echo s258_foot_columns(); ?>
    </div>
</footer>
