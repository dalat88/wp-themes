<?php defined('ABSPATH') || exit; $utgd_sid = 'utgd-s-' . wp_unique_id(); ?>
<form class="utgd-scout" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($utgd_sid); ?>">Tìm kiếm</label>
    <input type="search" id="<?php echo esc_attr($utgd_sid); ?>" name="s" placeholder="Tìm bài viết…" value="<?php echo esc_attr(get_search_query()); ?>">
    <button type="submit" aria-label="Tìm kiếm"><?php echo utgd_icon('search'); ?></button>
</form>
