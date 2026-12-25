<?php
defined('ABSPATH') || exit;
?>
<footer class="s210-backroom">
    <div class="s210-backroom-in">
        <div class="s210-backroom-say">
            <h2 class="s210-plinth-title"><?php echo esc_html(S210_SITE['brand']); ?></h2>
            <p><?php echo esc_html(S210_SITE['about']); ?></p>
            <p>MatchCenter hoạt động độc lập, không đại diện cho giải đấu hay câu lạc bộ nào.</p>
        </div>
        <?php echo s210_foot_columns(); ?>
    </div>
    <?php echo s210_nav('legal', 's210-notices', 'Chính sách'); ?>
</footer>
