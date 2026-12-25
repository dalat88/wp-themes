<?php defined('ABSPATH') || exit; $kzca_sid = 'kzca-s-' . wp_unique_id(); ?>
<form class="kzca-trace" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($kzca_sid); ?>">Tìm kiếm</label>
    <input type="search" id="<?php echo esc_attr($kzca_sid); ?>" name="s" placeholder="Tìm bài viết…" value="<?php echo esc_attr(get_search_query()); ?>">
    <button type="submit" aria-label="Tìm kiếm"><?php echo kzca_icon('search'); ?></button>
</form>
