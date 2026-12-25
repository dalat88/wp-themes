<?php
defined('ABSPATH') || exit;
?>
<footer class="s180-parc">
    <div class="s180-parc-flag" aria-hidden="true"></div>
    <div class="s180-parc-in">
        <div class="s180-parc-top">
            <?php echo s180_brand(); ?>
            <p><?php echo esc_html(S180_SITE['about']); ?></p>
        </div>
        <div class="s180-parc-cols">
            <?php echo s180_foot_columns(); ?>
            <div class="s180-parc-last">
                <?php echo s180_search_form(); ?>
                <p>Vạch Xuất Phát không thuộc Formula 1, FIA, đội đua hay nhà tài trợ nào. Tên giải chỉ dùng để gọi đúng môn thể thao. © <?php echo esc_html(s180_time('Y')); ?></p>
            </div>
        </div>
        <?php echo s180_nav('legal', 's180-parc-legal', 'Chính sách'); ?>
    </div>
</footer>
