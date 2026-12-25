<?php
defined('ABSPATH') || exit;
?>
<footer class="s215-plinth">
    <div class="s215-plinth-in">
        <div class="s215-plinth-arms"><?php echo s215_foot_columns(); ?></div>
        <div class="s215-plinth-cup">
            <?php echo s215_brand(); ?>
            <p><?php echo esc_html(S215_SITE['about']); ?></p>
            <p>Trang do người hâm mộ làm, không thuộc ban tổ chức cúp hay câu lạc bộ nào.</p>
        </div>
    </div>
    <div class="s215-plinth-end">
        <p>© <?php echo esc_html(s215_time('Y') . ' ' . S215_SITE['brand']); ?></p>
        <?php echo s215_nav('legal', 's215-terms', 'Chính sách'); ?>
    </div>
</footer>
