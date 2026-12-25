<?php defined('ABSPATH') || exit; $gosc_sid = 'gosc-s-' . wp_unique_id(); ?>
<form class="gosc-probe" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($gosc_sid); ?>">Tìm kiếm</label>
    <input type="search" id="<?php echo esc_attr($gosc_sid); ?>" name="s" placeholder="Tìm bài viết…" value="<?php echo esc_attr(get_search_query()); ?>">
    <button type="submit" aria-label="Tìm kiếm"><?php echo gosc_icon('search'); ?></button>
</form>
