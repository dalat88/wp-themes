<?php defined('ABSPATH') || exit; $bdtv_sid = 'bdtv-s-' . wp_unique_id(); ?>
<form class="bdtv-searcher" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($bdtv_sid); ?>">Tìm kiếm</label>
    <input type="search" id="<?php echo esc_attr($bdtv_sid); ?>" name="s" placeholder="Tìm bài viết…" value="<?php echo esc_attr(get_search_query()); ?>">
    <button type="submit" aria-label="Tìm kiếm"><?php echo bdtv_icon('search'); ?></button>
</form>
