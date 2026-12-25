<?php
defined('ABSPATH') || exit;
?>
<footer class="s239-exit">
    <svg class="s239-exit-seats" viewBox="0 0 1200 46" preserveAspectRatio="xMidYMax slice" aria-hidden="true"><defs><pattern id="s239-seat" width="60" height="46" patternUnits="userSpaceOnUse"><path d="M5 46V16A11 11 0 0 1 16 5h28a11 11 0 0 1 11 11v30z"/></pattern></defs><rect width="1200" height="46" fill="url(#s239-seat)"/></svg>
    <div class="s239-exit-in">
        <div class="s239-exit-say">
            <?php echo s239_brand(); ?>
            <p><?php echo esc_html(S239_SITE['about']); ?></p>
        </div>
        <div class="s239-exit-cols"><?php echo s239_foot_columns(); ?></div>
        <p class="s239-exit-end"><?php echo esc_html(S239_SITE['brand'] . ' ' . s239_time('Y')); ?>. Nhà hát tư nhân của người mê bóng: không thuộc giải đấu, câu lạc bộ, công ty xổ số hay nhà phát hành nào.</p>
        <?php echo s239_nav('legal', 's239-exit-legal', 'Chính sách'); ?>
    </div>
</footer>
