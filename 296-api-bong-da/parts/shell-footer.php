<?php
defined('ABSPATH') || exit;
?>
<footer class="s192-tailer">
    <div class="s192-tailer-rows">
        <?php echo s192_foot_columns(); ?>
    </div>
    <div class="s192-tailer-end">
        <p><?php echo esc_html(S192_SITE['about']); ?> Tài liệu độc lập, không phải văn bản của đơn vị vận hành API, giải đấu hay câu lạc bộ.</p>
        <?php echo s192_nav('legal', 's192-tailer-legal', 'Chính sách'); ?>
    </div>
</footer>
