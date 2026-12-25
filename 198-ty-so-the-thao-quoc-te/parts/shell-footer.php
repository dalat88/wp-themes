<?php
defined('ABSPATH') || exit;
?>
<footer class="s200-horizon">
    <svg class="s200-horizon-line" viewBox="0 0 1440 150" preserveAspectRatio="none" aria-hidden="true"><path class="s200-horizon-fill" d="M0 150Q720-110 1440 150z"/><path class="s200-horizon-edge" d="M0 150Q720-110 1440 150"/></svg>
    <div class="s200-horizon-in">
        <div class="s200-casing s200-horizon-say">
            <?php echo s200_brand(); ?>
            <p><?php echo esc_html(S200_SITE['about']); ?></p>
            <p>Trang độc lập, không thuộc liên đoàn quốc tế, giải đấu hay câu lạc bộ nào.</p>
        </div>
        <div class="s200-casing s200-horizon-cols"><?php echo s200_foot_columns(); ?></div>
        <div class="s200-casing"><?php echo s200_nav('legal', 's200-horizon-legal', 'Chính sách'); ?></div>
    </div>
</footer>
