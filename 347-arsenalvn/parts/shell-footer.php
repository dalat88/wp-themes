<?php
defined('ABSPATH') || exit;
?>
<footer class="s273-yard">
    <div class="s273-yard-in">
        <div class="s273-yard-links"><?php echo s273_foot_columns(); ?></div>
        <div class="s273-yard-plate">
            <?php echo s273_brand(); ?>
            <p><?php echo esc_html(S273_SITE['about']); ?></p>
            <p><strong>Trang do người hâm mộ dựng.</strong> Câu lạc bộ Arsenal, ban tổ chức Ngoại hạng Anh và các liên đoàn không quản lý, không tài trợ và không duyệt nội dung ở đây.</p>
        </div>
        <?php echo s273_nav('legal', 's273-yard-legal', 'Chính sách'); ?>
    </div>
</footer>
