<?php
defined('ABSPATH') || exit;
?>
<footer class="s280-hem">
    <div class="s280-hem-say">
        <p><?php echo esc_html(S280_SITE['about']); ?></p>
        <p>Người hâm mộ Inter tự may trang này. FC Internazionale Milano, Serie A và UEFA không phải chủ trang và không có tiếng nói trong nội dung.</p>
    </div>
    <?php echo s280_foot_columns(); ?>
    <?php echo s280_nav('legal', 's280-hem-legal', 'Chính sách'); ?>
</footer>
