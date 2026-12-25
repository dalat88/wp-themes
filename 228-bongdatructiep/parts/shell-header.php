<?php
defined('ABSPATH') || exit;
$day = s241_fb_day(s241_day());
$live = s241_fb_live();
$n = s241_event_counts($day['items']);
?>
<header class="s241-van">
    <div class="s241-van-bar">
        <?php echo s241_brand(); ?>
        <?php echo s241_live('signal', s241_signal(count($live['items']), $n['ns'], $n['ft'], $live), is_front_page()); ?>
        <?php echo s241_menu_button('s241-menulist'); ?>
    </div>
    <div class="s241-van-keys" id="s241-menulist">
        <?php echo s241_nav('main', 's241-keys-main', 'Bàn chuyển kênh'); ?>
        <?php echo s241_nav('top', 's241-keys-side', 'Liên kết phụ'); ?>
    </div>
</header>
