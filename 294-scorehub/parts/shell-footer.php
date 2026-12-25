<?php
defined('ABSPATH') || exit;
?>
<footer class="s207-flap">
    <svg class="s207-flap-fold" viewBox="0 0 1200 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0h1200L640 80q-40 14-80 0z"/></svg>
    <div class="s207-flap-in">
        <?php echo s207_foot_columns(); ?>
        <div class="s207-flap-say">
            <h2 class="s207-plinth-title"><?php echo esc_html(S207_SITE['brand']); ?></h2>
            <p><?php echo esc_html(S207_SITE['about']); ?></p>
            <p>ScoreHub là trang độc lập, không thay mặt liên đoàn hay ban tổ chức giải nào.</p>
        </div>
    </div>
    <?php echo s207_nav('legal', 's207-notices', 'Chính sách'); ?>
</footer>
