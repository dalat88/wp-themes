<?php
defined('ABSPATH') || exit;
?>
<footer class="s120-sole">
    <div class="s120-awning" aria-hidden="true"></div>
    <div class="s120-sole-in">
        <?php echo s120_brand(); ?>
        <p class="s120-sole-say"><?php echo esc_html(S120_SITE['about']); ?></p>
        <div class="s120-sole-cols"><?php echo s120_foot_columns(); ?></div>
        <?php echo s120_nav('legal', 's120-policy', 'Chính sách'); ?>
        <p class="s120-sole-end">© <?php echo esc_html(s120_time('Y') . ' ' . S120_SITE['brand']); ?>. Không phải trang của ban tổ chức bóng đá Pháp, không nhận ủy quyền từ đội bóng nào.</p>
    </div>
</footer>
