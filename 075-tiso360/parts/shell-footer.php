<?php
defined('ABSPATH') || exit;
?>
<footer class="s204-closing">
    <div class="s204-closing-stand">
        <div class="s204-closing-about">
            <?php echo s204_brand(); ?>
            <p><?php echo esc_html(S204_SITE['about']); ?></p>
        </div>
        <?php echo s204_foot_columns(); ?>
    </div>
    <div class="s204-closing-track">
        <p>TiSo360 là trang độc lập, không thuộc sân vận động, câu lạc bộ hay ban tổ chức giải nào.</p>
        <?php echo s204_nav('legal', 's204-policy', 'Chính sách'); ?>
    </div>
</footer>
