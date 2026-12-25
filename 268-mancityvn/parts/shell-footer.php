<?php
defined('ABSPATH') || exit;
?>
<footer class="s274-delta">
    <svg class="s274-delta-wave" viewBox="0 0 1200 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40V18c100-24 200-24 300 0s200 24 300 0 200-24 300 0 200 24 300 0v22z"/></svg>
    <div class="s274-delta-in">
        <p class="s274-delta-about"><?php echo esc_html(S274_SITE['about']); ?></p>
        <div class="s274-delta-links"><?php echo s274_foot_columns(); ?></div>
        <p class="s274-delta-fan"><?php echo esc_html(S274_SITE['brand']); ?> là trang riêng của người hâm mộ Manchester City. Câu lạc bộ, giải đấu và liên đoàn không tham gia làm trang này.</p>
        <?php echo s274_nav('legal', 's274-delta-legal', 'Chính sách'); ?>
    </div>
</footer>
