<?php
defined('ABSPATH') || exit;
?>
<header class="s108-globe">
    <ul class="s108-cities" aria-label="Giờ các thành phố">
        <?php foreach (array('America/New_York' => 'New York', 'Europe/London' => 'London', 'Africa/Cairo' => 'Cairo', 'Asia/Ho_Chi_Minh' => 'Hà Nội', 'Asia/Tokyo' => 'Tokyo', 'Australia/Sydney' => 'Sydney') as $zone => $city) : ?>
            <li<?php echo $city === 'Hà Nội' ? ' class="s108-city-home"' : ''; ?>><?php echo esc_html($city); ?> <time data-zone="<?php echo esc_attr($zone); ?>"><?php echo esc_html(s108_local(time(), $zone)); ?></time></li>
        <?php endforeach; ?>
    </ul>
    <div class="s108-globe-in">
        <?php echo s108_brand(); ?>
        <?php echo s108_menu_button('s108-navlist'); ?>
        <div class="s108-globe-menu" id="s108-navlist">
            <?php echo s108_nav('main', 's108-routes-nav', 'Menu chính'); ?>
            <?php echo s108_nav('top', 's108-globe-more', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
