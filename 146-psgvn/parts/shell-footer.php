<?php
defined('ABSPATH') || exit;
?>
<footer class="s279-finale">
    <div class="s279-container">
        <?php echo s279_foot_columns(); ?>
        <div class="s279-finale-credit">
            <p><?php echo esc_html(S279_SITE['about']); ?></p>
            <p>Buổi diễn này do người hâm mộ PSG dàn dựng. Câu lạc bộ Paris Saint-Germain, Ligue 1 và UEFA không có mặt trong ê kíp, không xét duyệt và không liên đới.</p>
            <?php echo s279_nav('legal', 's279-finale-legal', 'Chính sách'); ?>
        </div>
        <p class="s279-finale-word" aria-hidden="true">Paris</p>
    </div>
</footer>
