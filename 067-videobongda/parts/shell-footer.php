<?php
defined('ABSPATH') || exit;
?>
<footer class="s245-crate">
    <div class="s245-crate-in">
        <p class="s245-crate-sticker">Xem xong nhớ tua lại</p>
        <div class="s245-crate-side">
            <p class="s245-crate-about"><?php echo esc_html(S245_SITE['about']); ?></p>
            <div class="s245-crate-cols"><?php echo s245_foot_columns(); ?></div>
        </div>
    </div>
    <div class="s245-crate-end">
        <p>Băng nào cũng có chủ: bản quyền clip thuộc kênh đăng. <?php echo esc_html(S245_SITE['brand']); ?> là trang cá nhân, không gắn với giải, đội hay đài nào. Năm <?php echo esc_html(s245_time('Y')); ?>.</p>
        <?php echo s245_nav('legal', 's245-crate-legal', 'Chính sách'); ?>
    </div>
</footer>
