<?php
defined('ABSPATH') || exit;

global $wp_query;
$term = is_category() ? get_queried_object() : null;
$title = is_search() ? 'Kết quả cho “' . get_search_query(false) . '”' : (is_home() ? get_the_title((int) get_option('page_for_posts')) : wp_strip_all_tags(single_term_title('', false) ?: get_the_archive_title()));
$lead = is_search() ? $wp_query->found_posts . ' bài khớp từ khoá.' : ($term ? wp_strip_all_tags($term->description) : (is_home() ? (string) get_post_field('post_excerpt', (int) get_option('page_for_posts')) : ''));
?>
<div class="s129-container s129-sheetpage s129-sheetpage-list">
    <?php echo s129_page_head($title, $lead, is_search() ? s129_search_form() : ''); ?>
    <?php echo s129_cat_nav($term ? $term->slug : ''); ?>
    <?php if (is_home() && !is_paged() && ($copy = get_post_field('post_content', (int) get_option('page_for_posts')))) : ?>
        <div class="s129-prose"><?php echo apply_filters('the_content', $copy); ?></div>
    <?php endif; ?>
    <?php if (have_posts()) : ?>
        <?php echo s129_post_grid(array_map('s129_post_item', $wp_query->posts)); ?>
        <?php echo s129_pages_links(); ?>
    <?php else : ?>
        <?php load_template(get_stylesheet_directory() . '/parts/entry-none.php', false); ?>
    <?php endif; ?>
</div>
