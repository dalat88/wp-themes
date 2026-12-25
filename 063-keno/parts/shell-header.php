<?php
defined('ABSPATH') || exit;

$keno = s166_vl('keno', 1);
$attrs = s166_clock_attrs($keno);
?>
<header class="s166-mast">
    <div class="s166-casing s166-mast-in">
        <?php echo s166_brand(); ?>
        <p class="s166-mast-say"><?php echo esc_html('Bảng 80 số và đồng hồ kỳ quay'); ?></p>
        <?php echo s166_nav('top', 's166-mast-links', 'Liên kết phụ'); ?>
    </div>
</header>
<div class="s166-dock">
    <div class="s166-dock-in">
        <?php if ($attrs !== '') : ?>
            <a class="s166-dock-time" href="<?php echo esc_url(s166_url('vl-game', array('keno'))); ?>"<?php echo $attrs; ?>>
                <svg viewBox="0 0 400 400" aria-hidden="true"><circle cx="200" cy="200" r="150"/><circle data-whole pathLength="1" cx="200" cy="200" r="150"/></svg>
                <span class="s166-sr">Kỳ Keno kế tiếp sau</span>
                <b data-left><?php echo esc_html(s166_time('H:i', $keno['next'])); ?></b>
            </a>
        <?php endif; ?>
        <div class="s166-dock-panel" id="s166-dropdown">
            <?php echo s166_nav('main', 's166-dock-menu', 'Menu chính'); ?>
        </div>
        <?php echo s166_menu_button('s166-dropdown'); ?>
    </div>
</div>
