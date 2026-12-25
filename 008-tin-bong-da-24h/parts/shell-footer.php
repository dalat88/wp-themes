<?php
defined('ABSPATH') || exit;
?>
<footer class="s141-sign">
    <div class="s141-outer">
        <div class="s141-sign-lead">
            <p class="s141-sign-say"><?php echo esc_html(S141_SITE['about']); ?></p>
            <?php echo s141_search_form('Tìm trong bài viết'); ?>
        </div>
        <div class="s141-sign-lists"><?php echo s141_foot_columns(); ?></div>
        <div class="s141-sign-end">
            <p>© <?php echo esc_html(s141_time('Y') . ' ' . S141_SITE['brand']); ?>. Trang độc lập, không đại diện cho liên đoàn, ban tổ chức giải hay câu lạc bộ nào.</p>
            <?php echo s141_nav('legal', 's141-sign-legal', 'Quy định'); ?>
        </div>
    </div>
</footer>
