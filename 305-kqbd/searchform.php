<?php defined('ABSPATH') || exit; $kqb_sid = 'kqb-s-' . wp_unique_id(); ?>
<form class="kqb-scan" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($kqb_sid); ?>">Tìm kiếm</label>
    <input type="search" id="<?php echo esc_attr($kqb_sid); ?>" name="s" placeholder="Tìm bài viết…" value="<?php echo esc_attr(get_search_query()); ?>">
    <button type="submit" aria-label="Tìm kiếm"><?php echo kqb_icon('search'); ?></button>
</form>
