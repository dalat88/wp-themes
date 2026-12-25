<?php
defined('ABSPATH') || exit;
?>
<footer class="s206-patch">
    <div class="s206-patch-in">
        <?php echo s206_foot_columns(); ?>
        <div class="s206-patch-say">
            <h2 class="s206-bottomline-title"><?php echo esc_html(S206_SITE['brand']); ?></h2>
            <p><?php echo esc_html(S206_SITE['about']); ?></p>
            <p>LiveMatch độc lập với các giải, câu lạc bộ và đơn vị phát sóng.</p>
        </div>
    </div>
    <?php echo s206_nav('legal', 's206-rules', 'Chính sách'); ?>
</footer>
