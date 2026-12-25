<?php
defined('ABSPATH') || exit;
?>
<footer class="s250-start">
    <div class="s250-start-in">
        <svg class="s250-start-mark" viewBox="0 0 120 80" aria-hidden="true"><path d="M58 6v68L4 40zM116 6v68L62 40z"/></svg>
        <div>
            <p class="s250-start-about"><?php echo esc_html(S250_SITE['about']); ?></p>
            <div class="s250-start-cols"><?php echo s250_foot_columns(); ?></div>
            <p class="s250-start-note"><?php echo esc_html(S250_SITE['brand']); ?> do cá nhân lập ra và tự trả chi phí, không trực thuộc kênh, giải hay đội nào có clip trên trang. <?php echo esc_html(s250_time('Y')); ?>.</p>
            <?php echo s250_nav('legal', 's250-start-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
