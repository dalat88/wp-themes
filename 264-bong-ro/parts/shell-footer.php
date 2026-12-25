<?php
defined('ABSPATH') || exit;
?>
<footer class="s171-base">
    <svg class="s171-base-key" viewBox="0 0 600 150" aria-hidden="true">
        <path d="M0 2h600M170 2a130 130 0 0 0 260 0"/>
    </svg>
    <div class="s171-outer s171-base-in">
        <div class="s171-base-say">
            <?php echo s171_brand(); ?>
            <p><?php echo esc_html(S171_SITE['about']); ?></p>
        </div>
        <?php echo s171_foot_columns(); ?>
        <div class="s171-base-end">
            <p>© <?php echo esc_html(s171_time('Y') . ' ' . S171_SITE['brand']); ?>. Trang độc lập cho người hâm mộ, không thuộc NBA, FIBA hay bất kỳ câu lạc bộ bóng rổ nào.</p>
            <?php echo s171_nav('legal', 's171-base-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
