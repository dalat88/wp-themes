<?php
defined('ABSPATH') || exit;
?>
<footer class="s246-turf">
    <div class="s246-turf-in">
        <div class="s246-penalty"><?php echo s246_foot_columns(); ?></div>
        <div class="s246-arc" aria-hidden="true"></div>
        <p class="s246-turf-about"><?php echo esc_html(S246_SITE['about']); ?></p>
        <p>Trang do người xem bóng đá lập ra, không thuộc giải đấu hay câu lạc bộ nào. Clip phát thẳng từ YouTube của chủ kênh. <?php echo esc_html(S246_SITE['brand'] . ', ' . s246_time('Y')); ?>.</p>
        <?php echo s246_nav('legal', 's246-turf-legal', 'Chính sách'); ?>
    </div>
</footer>
