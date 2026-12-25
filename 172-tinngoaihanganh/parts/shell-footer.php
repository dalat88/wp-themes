<?php
defined('ABSPATH') || exit;
?>
<footer class="s255-counter">
    <div class="s255-counter-in">
        <div class="s255-counter-own">
            <?php echo s255_brand(); ?>
            <p><?php echo esc_html(S255_SITE['about']); ?></p>
            <p class="s255-counter-free">Quán tin của người hâm mộ. Không thuộc ban tổ chức Ngoại hạng Anh, câu lạc bộ, liên đoàn, công ty xổ số hay nhà phát hành nào.</p>
            <?php echo s255_nav('legal', 's255-counter-legal', 'Chính sách'); ?>
        </div>
        <?php echo s255_foot_columns(); ?>
    </div>
</footer>
