<?php defined('ABSPATH') || exit; $bzke_sid = 'bzke-s-' . wp_unique_id(); ?>
<form class="bzke-probe" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($bzke_sid); ?>">Tìm kiếm</label>
    <input type="search" id="<?php echo esc_attr($bzke_sid); ?>" name="s" placeholder="Tìm bài viết…" value="<?php echo esc_attr(get_search_query()); ?>">
    <button type="submit" aria-label="Tìm kiếm"><?php echo bzke_icon('search'); ?></button>
</form>
