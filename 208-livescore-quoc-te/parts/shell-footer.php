<?php
defined('ABSPATH') || exit;
?>
<footer class="s108-sand">
    <svg class="s108-sand-ball" viewBox="0 0 600 600" aria-hidden="true"><circle cx="300" cy="300" r="290"/><ellipse cx="300" cy="300" rx="215" ry="290"/><ellipse cx="300" cy="300" rx="115" ry="290"/><path d="M300 10v580M10 300h580M52 150h496M52 450h496"/></svg>
    <div class="s108-sand-in">
        <div class="s108-sand-say">
            <?php echo s108_brand(); ?>
            <p><?php echo esc_html(S108_SITE['about']); ?></p>
            <p>Trang không đại diện cho liên đoàn quốc gia, giải quốc tế hay câu lạc bộ nào có tên trên bản đồ.</p>
        </div>
        <div class="s108-sand-links"><?php echo s108_foot_columns(); ?></div>
        <div class="s108-sand-end">
            <?php echo s108_nav('legal', 's108-sand-law', 'Chính sách'); ?>
            <p><?php echo esc_html(s108_time('Y') . ', ' . S108_SITE['brand']); ?></p>
        </div>
    </div>
</footer>
