<?php
defined('ABSPATH') || exit;
?>
<footer class="s275-garden">
    <div class="s275-garden-hedge" aria-hidden="true"></div>
    <div class="s275-garden-in">
        <div class="s275-garden-say">
            <p class="s275-garden-about"><?php echo esc_html(S275_SITE['about']); ?></p>
            <p>Người hâm mộ Chelsea trồng và tưới vườn này. Nó không thuộc câu lạc bộ, không thuộc Ngoại hạng Anh, UEFA hay liên đoàn bóng đá Anh.</p>
            <?php echo s275_nav('legal', 's275-garden-legal', 'Chính sách'); ?>
        </div>
        <?php echo s275_foot_columns(); ?>
    </div>
</footer>
