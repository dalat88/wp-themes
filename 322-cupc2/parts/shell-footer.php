<?php
defined('ABSPATH') || exit;
?>
<footer class="s263-hearth">
    <div class="s263-hearth-lead">
        <p><?php echo esc_html(S263_SITE['about']); ?></p>
    </div>
    <div class="s263-hearth-in">
        <?php echo s263_foot_columns(); ?>
        <div class="s263-hearth-say">
            <p><?php echo esc_html(S263_SITE['brand']); ?> là trang cá nhân của người thức khuya xem cúp C2. Trang không đại diện cho Europa League, đội bóng hay đài truyền hình nào.</p>
            <?php echo s263_nav('legal', 's263-cinders', 'Chính sách'); ?>
            <p>© <?php echo esc_html(s263_time('Y')); ?></p>
        </div>
    </div>
</footer>
