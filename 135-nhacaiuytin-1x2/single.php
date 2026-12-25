<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $utmw_cat = get_the_category();
    ?>
<div class="utmw-shellbox utmw-mesh">
    <div class="utmw-flow">
        <?php
        $crumbs = array(array('Tin tức', utmw_url('news')));
        if ($utmw_cat) {
            $crumbs[] = array($utmw_cat[0]->name, get_category_link($utmw_cat[0]));
        }
        $crumbs[] = array(utmw_crumb_name());
        echo utmw_page_top($crumbs, get_the_title(), utmw_post_lead());
        ?>
    <article <?php post_class('utmw-frame utmw-narrative'); ?>>
        <?php if (has_post_thumbnail()) : ?>
            <figure class="utmw-narrative-jacket"><?php the_post_thumbnail('large', array('loading' => 'eager', 'fetchpriority' => 'high')); ?></figure>
        <?php endif; ?>
        <div class="utmw-prose"><?php the_content(); ?></div>
        <?php wp_link_pages(); ?>
        <?php echo utmw_post_match_strip(get_the_ID()); ?>
        <p class="utmw-narrative-facts">Đăng <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y')); ?></time> · <?php the_author(); ?><?php echo get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('d/m/Y')) : ''; ?></p>
        <?php the_tags('<p class="utmw-tagrow">', '', '</p>'); ?>
    </article>
        <?php
        $related = new WP_Query(array('posts_per_page' => 4, 'post__not_in' => array(get_the_ID()), 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'category__in' => wp_list_pluck($utmw_cat, 'term_id')));
        if ($related->have_posts()) :
            echo '<h2 class="utmw-tagline">Bài viết liên quan</h2><div class="utmw-articles">';
            while ($related->have_posts()) {
                $related->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
        endif;
        if (comments_open() || get_comments_number()) {
            comments_template();
        }
        ?>
    </div>
    <aside class="utmw-colbox"><?php echo utmw_post_match_panel(get_the_ID()); ?><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
