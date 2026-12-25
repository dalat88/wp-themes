<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $skdc_cat = get_the_category();
    ?>
<div class="skdc-outer skdc-mesh">
    <div class="skdc-flow">
        <?php
        $crumbs = array(array('Tin tức', skdc_url('news')));
        if ($skdc_cat) {
            $crumbs[] = array($skdc_cat[0]->name, get_category_link($skdc_cat[0]));
        }
        $crumbs[] = array(skdc_crumb_name());
        echo skdc_page_top($crumbs, get_the_title(), skdc_post_lead());
        ?>
    <article <?php post_class('skdc-compartment skdc-article'); ?>>
        <?php if (has_post_thumbnail()) : ?>
            <figure class="skdc-article-coverart"><?php the_post_thumbnail('large', array('loading' => 'eager', 'fetchpriority' => 'high')); ?></figure>
        <?php endif; ?>
        <div class="skdc-passage"><?php the_content(); ?></div>
        <?php wp_link_pages(); ?>
        <?php echo skdc_post_match_strip(get_the_ID()); ?>
        <p class="skdc-article-about">Đăng <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y')); ?></time> · <?php the_author(); ?><?php echo get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('d/m/Y')) : ''; ?></p>
        <?php the_tags('<p class="skdc-tokens">', '', '</p>'); ?>
    </article>
        <?php
        $related = new WP_Query(array('posts_per_page' => 4, 'post__not_in' => array(get_the_ID()), 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'category__in' => wp_list_pluck($skdc_cat, 'term_id')));
        if ($related->have_posts()) :
            echo '<h2 class="skdc-secondline">Bài viết liên quan</h2><div class="skdc-articles">';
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
    <aside class="skdc-lane"><?php echo skdc_post_match_panel(get_the_ID()); ?><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
