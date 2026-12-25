<?php
defined('ABSPATH') || exit;
?>
<footer class="s189-base">
    <div class="s189-base-card">
        <p class="s189-base-name"><?php echo esc_html(S189_SITE['brand']); ?></p>
        <p><?php echo esc_html(S189_SITE['about']); ?></p>
        <p class="s189-base-note">© <?php echo esc_html(s189_time('Y') . ' ' . S189_SITE['brand']); ?>. Người xem MLBB tự làm. Không thuộc Moonton, MPL hay đội tuyển nào.</p>
    </div>
    <?php echo s189_foot_columns(); ?>
    <?php echo s189_nav('legal', 's189-policy', 'Chính sách'); ?>
</footer>
