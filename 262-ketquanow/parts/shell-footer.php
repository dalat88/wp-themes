<?php
defined('ABSPATH') || exit;
?>
<footer class="s205-tear">
    <div class="s205-tear-in">
        <p class="s205-tear-name"><?php echo esc_html(S205_SITE['brand']); ?></p>
        <p class="s205-tear-about"><?php echo esc_html(S205_SITE['about']); ?></p>
        <div class="s205-tear-cols"><?php echo s205_foot_columns(); ?></div>
        <?php echo s205_nav('legal', 's205-notices', 'Chính sách'); ?>
        <div class="s205-bars" aria-hidden="true"></div>
        <p class="s205-tear-own">Trang KetQuaNow hoạt động độc lập và không đại diện cho giải đấu hay câu lạc bộ nào.</p>
    </div>
</footer>
