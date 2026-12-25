<?php defined('ABSPATH') || exit; $skpr_sid = 'skpr-s-' . wp_unique_id(); ?>
<form class="skpr-probe" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($skpr_sid); ?>">Tìm kiếm</label>
    <input type="search" id="<?php echo esc_attr($skpr_sid); ?>" name="s" placeholder="Tìm bài viết…" value="<?php echo esc_attr(get_search_query()); ?>">
    <button type="submit" aria-label="Tìm kiếm"><?php echo skpr_icon('search'); ?></button>
</form>
