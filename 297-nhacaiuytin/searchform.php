<?php defined('ABSPATH') || exit; $ncu_sid = 'ncu-s-' . wp_unique_id(); ?>
<form class="ncu-searcher" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($ncu_sid); ?>">Tìm kiếm</label>
    <input type="search" id="<?php echo esc_attr($ncu_sid); ?>" name="s" placeholder="Tìm bài viết…" value="<?php echo esc_attr(get_search_query()); ?>">
    <button type="submit" aria-label="Tìm kiếm"><?php echo ncu_icon('search'); ?></button>
</form>
