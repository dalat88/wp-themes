<?php
defined('ABSPATH') || exit;
?>
<footer class="s130-sum">
    <div class="s130-sum-half s130-sum-minus">
        <p class="s130-sum-sign" aria-hidden="true">−</p>
        <p class="s130-sum-name"><?php echo esc_html(S130_SITE['brand']); ?></p>
        <p><?php echo esc_html(S130_SITE['about']); ?></p>
        <p>Không gắn với liên đoàn, giải đấu hay đội bóng nào. <?php echo esc_html(s130_time('Y')); ?></p>
        <?php echo s130_nav('legal', 's130-sum-legal', 'Chính sách'); ?>
    </div>
    <div class="s130-sum-half s130-sum-plus">
        <p class="s130-sum-sign" aria-hidden="true">+</p>
        <div class="s130-sum-cols"><?php echo s130_foot_columns(); ?></div>
    </div>
</footer>
