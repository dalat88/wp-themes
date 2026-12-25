<?php
defined('ABSPATH') || exit;
?>
<footer class="s214-ground">
    <svg class="s214-hills" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 70 C180 10 300 90 470 60 S780 0 960 48 1260 96 1440 34 V120 H0z"/>
    </svg>
    <div class="s214-ground-in">
        <div class="s214-ground-mid">
            <?php echo s214_brand(); ?>
            <p><?php echo esc_html(S214_SITE['about']); ?></p>
        </div>
        <div class="s214-ground-cols"><?php echo s214_foot_columns(); ?></div>
        <div class="s214-ground-end">
            <?php echo s214_nav('legal', 's214-rules', 'Chính sách'); ?>
            <p>© <?php echo esc_html(s214_time('Y') . ' ' . S214_SITE['brand']); ?>. Trang do người hâm mộ dựng, đứng ngoài mọi giải đấu, câu lạc bộ và đài truyền hình.</p>
        </div>
    </div>
</footer>
