<?php
defined('ABSPATH') || exit;
?>
<footer class="s170-bottomline">
    <?php echo s170_wave('s170-bottomline-wave'); ?>
    <div class="s170-bottomline-sea">
        <div class="s170-outer s170-bottomline-in">
            <div class="s170-bottomline-first">
                <p class="s170-bottomline-about"><?php echo esc_html(S170_SITE['about']); ?></p>
                <?php echo s170_nav('legal', 's170-terms', 'Chính sách'); ?>
            </div>
            <?php echo s170_foot_columns(); ?>
        </div>
        <p class="s170-outer s170-bottomline-end"><?php echo esc_html(S170_SITE['brand'] . ' ' . s170_time('Y')); ?>. Trạm đo độc lập, không có quan hệ với Vietlott. Kết quả chính thức do Vietlott công bố.</p>
    </div>
</footer>
