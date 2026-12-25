<?php
defined('ABSPATH') || exit;
?>
<footer class="s248-tablet-wrap">
    <div class="s248-memory">
        <div class="s248-pins" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
        <p class="s248-memory-name"><?php echo esc_html(S248_SITE['brand']); ?></p>
        <p class="s248-memory-about"><?php echo esc_html(S248_SITE['about']); ?></p>
        <div class="s248-memory-cols"><?php echo s248_foot_columns(); ?></div>
        <div class="s248-memory-end">
            <p>Một trang độc lập làm bởi người hâm mộ, không phải cơ quan báo chí và không thay mặt ban tổ chức giải nào. Bản <?php echo esc_html(s248_time('Y')); ?>.</p>
            <?php echo s248_nav('legal', 's248-memory-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
