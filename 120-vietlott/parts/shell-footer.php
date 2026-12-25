<?php
defined('ABSPATH') || exit;
?>
<footer class="s160-half">
    <div class="s160-half-ball">
        <p class="s160-half-disc"><?php echo esc_html(S160_SITE['brand']); ?></p>
        <p class="s160-half-say"><?php echo esc_html(S160_SITE['about']); ?></p>
        <div class="s160-half-cols"><?php echo s160_foot_columns(); ?></div>
        <p class="s160-half-own">Trang này độc lập với Vietlott: không bán vé, không trả thưởng, không giữ tiền của ai. Người chơi phải đủ 18 tuổi.</p>
        <?php echo s160_nav('legal', 's160-policy', 'Chính sách'); ?>
        <p class="s160-half-own">© <?php echo esc_html(s160_time('Y') . ' ' . S160_SITE['brand']); ?></p>
    </div>
</footer>
