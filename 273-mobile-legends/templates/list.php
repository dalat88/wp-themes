<?php
defined('ABSPATH') || exit;

global $wp_query;
$term = is_category() ? get_queried_object() : null;
$title = is_search() ? 'Kết quả cho “' . get_search_query(false) . '”' : (is_home() ? get_the_title((int) get_option('page_for_posts')) : wp_strip_all_tags(single_term_title('', false) ?: get_the_archive_title()));
$lead = is_search() ? $wp_query->found_posts . ' bài khớp từ khoá.' : ($term ? wp_strip_all_tags($term->description) : (is_home() ? (string) get_post_field('post_excerpt', (int) get_option('page_for_posts')) : ''));
?>
<div class="s189-outer s189-document s189-document-list">
    <?php echo s189_page_head($title, $lead, is_search() ? s189_search_form() : ''); ?>
    <?php echo s189_cat_nav($term ? $term->slug : ''); ?>
    <?php if (is_home() && !is_paged() && ($copy = get_post_field('post_content', (int) get_option('page_for_posts')))) : ?>
        <div class="s189-prose"><?php echo apply_filters('the_content', $copy); ?></div>
    <?php endif; ?>
    <?php if (have_posts()) : ?>
        <?php echo s189_post_grid(array_map('s189_post_item', $wp_query->posts)); ?>
        <?php echo s189_pages_links(); ?>
    <?php else : ?>
        <?php load_template(get_stylesheet_directory() . '/parts/entry-none.php', false); ?>
    <?php endif; ?>
</div>
