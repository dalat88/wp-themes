<?php
defined('ABSPATH') || exit;
?>
<footer class="s158-base">
    <div class="s158-base-in">
        <p class="s158-base-say"><?php echo esc_html(S158_SITE['about']); ?></p>
        <p class="s158-base-say">Trang này độc lập, không đại diện cho công ty xổ số nào và không nhận ghi số. Loto ở đây chỉ là cách gọi hai chữ số cuối của mỗi giải.</p>
        <?php echo s158_foot_columns(); ?>
    </div>
    <p class="s158-base-name"><b><?php echo esc_html(S158_SITE['brand']); ?></b><span aria-hidden="true"><?php echo esc_html(S158_SITE['brand']); ?></span></p>
    <div class="s158-base-end">
        <?php echo s158_nav('legal', 's158-terms', 'Chính sách'); ?>
        <p>© <?php echo esc_html(s158_time('Y') . ' ' . S158_SITE['brand']); ?></p>
    </div>
</footer>
