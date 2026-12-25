<?php
defined('ABSPATH') || exit;
?>
<footer class="s187-wedge">
    <div class="s187-wedge-in">
        <p class="s187-wedge-name"><?php echo esc_html(S187_SITE['brand']); ?></p>
        <p class="s187-wedge-about"><?php echo esc_html(S187_SITE['about']); ?></p>
        <div class="s187-wedge-links"><?php echo s187_foot_columns(); ?></div>
        <div class="s187-wedge-end">
            <p>© <?php echo esc_html(s187_time('Y') . ' ' . S187_SITE['brand']); ?>. Trang của người xem, không có quan hệ với Riot Games, ban tổ chức VCT hay câu lạc bộ nào.</p>
            <?php echo s187_nav('legal', 's187-terms', 'Chính sách'); ?>
        </div>
    </div>
</footer>
