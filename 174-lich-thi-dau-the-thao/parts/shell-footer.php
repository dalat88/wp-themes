<?php
defined('ABSPATH') || exit;
?>
<footer class="s197-wall">
    <div class="s197-wall-lanes">
        <?php echo s197_foot_columns(); ?>
        <div class="s197-wall-legal">
            <h2 class="s197-bottomline-title">Quy định</h2>
            <?php echo s197_nav('legal', 's197-wall-links', 'Chính sách'); ?>
        </div>
    </div>
    <div class="s197-shellbox s197-wall-end">
        <?php echo s197_brand(); ?>
        <p><?php echo esc_html(S197_SITE['about']); ?></p>
        <p>Trang độc lập, không thuộc liên đoàn, ban tổ chức hay câu lạc bộ của môn nào.</p>
    </div>
</footer>
