<?php
defined('ABSPATH') || exit;
?>
<header class="s200-sky">
    <div class="s200-casing s200-sky-zones">
        <ul aria-label="Lệch giờ so với Hà Nội">
            <?php foreach (array('London' => 'Europe/London', 'New York' => 'America/New_York', 'Tokyo' => 'Asia/Tokyo', 'Sydney' => 'Australia/Sydney') as $city => $zone) : ?>
                <li><?php echo esc_html($city . ' ' . s200_zone_gap($zone)); ?></li>
            <?php endforeach; ?>
        </ul>
        <?php echo s200_nav('top', 's200-sky-more', 'Liên kết phụ'); ?>
    </div>
    <div class="s200-casing s200-sky-row">
        <?php echo s200_brand(); ?>
        <div class="s200-sky-menu" id="s200-dropdown">
            <?php echo s200_nav('main', 's200-sky-nav', 'Trang chính'); ?>
        </div>
        <?php echo s200_menu_button('s200-dropdown'); ?>
    </div>
</header>
