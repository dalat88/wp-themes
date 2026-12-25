<?php
defined('ABSPATH') || exit;

$day = (int) s190_time('z') + 1;
?>
<footer class="s190-yearend">
    <div class="s190-holder">
        <div class="s190-year">
            <p>Ngày thứ <?php echo $day; ?> của năm <?php echo esc_html(s190_time('Y')); ?></p>
            <svg viewBox="0 0 1060 140" aria-hidden="true"><defs><pattern id="s190-year-off" width="20" height="20" patternUnits="userSpaceOnUse"><rect width="16" height="16" rx="4"/></pattern><pattern id="s190-year-on" width="20" height="20" patternUnits="userSpaceOnUse"><rect width="16" height="16" rx="4"/></pattern></defs><path fill="url(#s190-year-off)" d="M0 0h1060v140H0z"/><path fill="url(#s190-year-on)" d="M0 0h<?php echo intdiv($day, 7) * 20; ?>v140H0zM0 0h<?php echo intdiv($day, 7) * 20 + 20; ?>v<?php echo $day % 7 * 20; ?>H0z"/></svg>
        </div>
        <div class="s190-yearend-grid">
            <div class="s190-yearend-about"><p class="s190-yearend-name"><?php echo esc_html(S190_SITE['brand']); ?></p><p><?php echo esc_html(S190_SITE['about']); ?></p></div>
            <?php echo s190_foot_columns(); ?>
        </div>
        <div class="s190-yearend-last"><p>© <?php echo esc_html(s190_time('Y') . ' ' . S190_SITE['brand']); ?>. Lịch soạn cho người xem esports, không phải lịch công bố của nhà phát hành hay ban tổ chức.</p><?php echo s190_nav('legal', 's190-terms', 'Chính sách'); ?></div>
    </div>
</footer>
