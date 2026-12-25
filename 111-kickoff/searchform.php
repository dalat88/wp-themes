<?php defined('ABSPATH') || exit; $kf_sid = 'kf-s-' . wp_unique_id(); ?>
<form class="kf-trace" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($kf_sid); ?>">Tìm kiếm</label>
    <input type="search" id="<?php echo esc_attr($kf_sid); ?>" name="s" placeholder="Tìm bài viết…" value="<?php echo esc_attr(get_search_query()); ?>">
    <button type="submit" aria-label="Tìm kiếm"><?php echo kf_icon('search'); ?></button>
</form>
