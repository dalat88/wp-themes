<?php
defined('ABSPATH') || exit;
?>
<footer class="s208-drawer">
    <div class="s208-drawer-in">
        <div class="s208-drawer-say">
            <?php echo s208_brand(); ?>
            <p><?php echo esc_html(S208_SITE['about']); ?></p>
            <p>TiSoOnline do một nhóm độc lập làm, không liên kết với đội bóng hay giải đấu nào.</p>
        </div>
        <?php echo s208_foot_columns(); ?>
    </div>
    <?php echo s208_nav('legal', 's208-terms', 'Chính sách'); ?>
</footer>
