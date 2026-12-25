<?php defined('ABSPATH') || exit; $kzcn_sid = 'kzcn-s-' . wp_unique_id(); ?>
<form class="kzcn-scout" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($kzcn_sid); ?>">Tìm kiếm</label>
    <input type="search" id="<?php echo esc_attr($kzcn_sid); ?>" name="s" placeholder="Tìm bài viết…" value="<?php echo esc_attr(get_search_query()); ?>">
    <button type="submit" aria-label="Tìm kiếm"><?php echo kzcn_icon('search'); ?></button>
</form>
