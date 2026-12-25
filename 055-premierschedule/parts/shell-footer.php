<?php
defined('ABSPATH') || exit;
?>
<footer class="s216-back">
    <div class="s216-back-card">
        <p class="s216-back-say"><?php echo esc_html(S216_SITE['about']); ?></p>
        <p>Sổ do người hâm mộ chép. Không thuộc ban tổ chức Ngoại hạng Anh, câu lạc bộ hay đài truyền hình nào.</p>
    </div>
    <div class="s216-back-list"><?php echo s216_foot_columns(); ?></div>
    <div class="s216-back-end">
        <span>© <?php echo esc_html(s216_time('Y') . ' ' . S216_SITE['brand']); ?></span>
        <?php echo s216_nav('legal', 's216-lawful', 'Chính sách'); ?>
    </div>
</footer>
