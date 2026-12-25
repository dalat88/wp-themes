<?php
defined('ABSPATH') || exit;
?>
<footer class="s182-delta">
    <svg class="s182-delta-river" viewBox="0 0 1200 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 30C200 0 320 60 600 30S980 0 1200 34V60H0z"/></svg>
    <div class="s182-delta-in">
        <div class="s182-delta-lanes"><?php echo s182_foot_columns(); ?></div>
        <p class="s182-delta-about"><?php echo esc_html(S182_SITE['about']); ?></p>
        <?php echo s182_nav('legal', 's182-rules', 'Chính sách'); ?>
        <p class="s182-delta-note">© <?php echo esc_html(s182_time('Y') . ' ' . S182_SITE['brand']); ?>. Trang độc lập cho người hâm mộ. Chúng tôi không đại diện cho hãng làm game, ban tổ chức giải hay bất cứ đội tuyển nào.</p>
    </div>
</footer>
