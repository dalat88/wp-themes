<?php
defined('ABSPATH') || exit;
?>
<footer class="s179-far">
    <div class="s179-far-line" aria-hidden="true"></div>
    <div class="s179-far-in">
        <p class="s179-far-name"><?php echo s179_brand(); ?></p>
        <div class="s179-far-row">
            <div class="s179-far-about">
                <p><?php echo esc_html(S179_SITE['about']); ?></p>
                <?php echo s179_search_form(); ?>
            </div>
            <?php echo s179_foot_columns(); ?>
        </div>
        <div class="s179-far-row s179-far-last">
            <p>Vạch Mười Thước là trang độc lập, không đại diện cho NFL, World Rugby, AFL hay đội nào. © <?php echo esc_html(s179_time('Y')); ?></p>
            <?php echo s179_nav('legal', 's179-far-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
