<?php
defined('ABSPATH') || exit;
?>
<footer class="s259-street">
    <div class="s259-street-in">
        <div class="s259-street-own">
            <?php echo s259_brand(); ?>
            <p><?php echo esc_html(S259_SITE['about']); ?></p>
            <p>Khu nhà tự quản, không liên quan tới câu lạc bộ, giải đấu, nhà đài hay công ty xổ số nào.</p>
        </div>
        <?php echo s259_foot_columns(); ?>
        <?php echo s259_nav('legal', 's259-street-legal', 'Chính sách'); ?>
    </div>
</footer>
