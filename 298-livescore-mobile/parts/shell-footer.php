<?php
defined('ABSPATH') || exit;
?>
<footer class="s107-prefs">
    <h2>Cài đặt và thông tin</h2>
    <?php echo s107_foot_columns(); ?>
    <?php echo s107_nav('legal', 's107-prefs-law', 'Chính sách'); ?>
    <div class="s107-prefs-note">
        <p><?php echo esc_html(S107_SITE['about']); ?></p>
        <p>Đây là trang web độc lập, không phải ứng dụng của giải đấu, câu lạc bộ hay hãng điện thoại nào.</p>
        <p><?php echo esc_html(S107_SITE['brand'] . ', ' . s107_time('Y')); ?></p>
    </div>
</footer>
