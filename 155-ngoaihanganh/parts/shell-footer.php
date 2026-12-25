<?php
defined('ABSPATH') || exit;
?>
<footer class="s261-seabed">
    <svg class="s261-seabed-edge" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 60V34c120-30 210 12 330 4s170-38 300-26 190 34 320 22 170-34 290-24 130 22 200 14v36z"/></svg>
    <div class="s261-seabed-in">
        <div class="s261-seabed-say">
            <p class="s261-seabed-name"><?php echo esc_html(S261_SITE['brand']); ?></p>
            <p><?php echo esc_html(S261_SITE['about']); ?></p>
            <p>Trang của người hâm mộ. Không thuộc ban tổ chức Ngoại hạng Anh, liên đoàn hay câu lạc bộ nào được nhắc tên.</p>
        </div>
        <div class="s261-seabed-links"><?php echo s261_foot_columns(); ?></div>
        <div class="s261-seabed-end">
            <span>© <?php echo esc_html(s261_time('Y') . ' ' . S261_SITE['brand']); ?></span>
            <?php echo s261_nav('legal', 's261-smallprint', 'Chính sách'); ?>
        </div>
    </div>
</footer>
