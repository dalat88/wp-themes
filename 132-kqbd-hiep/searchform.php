<?php defined('ABSPATH') || exit; $kzhi_sid = 'kzhi-s-' . wp_unique_id(); ?>
<form class="kzhi-searcher" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($kzhi_sid); ?>">Tìm kiếm</label>
    <input type="search" id="<?php echo esc_attr($kzhi_sid); ?>" name="s" placeholder="Tìm bài viết…" value="<?php echo esc_attr(get_search_query()); ?>">
    <button type="submit" aria-label="Tìm kiếm"><?php echo kzhi_icon('search'); ?></button>
</form>
