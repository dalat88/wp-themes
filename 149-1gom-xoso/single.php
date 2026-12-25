<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $goxs_cat = get_the_category();
    ?>
<div class="goxs-shellbox goxs-mesh">
    <div class="goxs-flow">
        <?php
        $crumbs = array(array('Tin tức', goxs_url('news')));
        if ($goxs_cat) {
            $crumbs[] = array($goxs_cat[0]->name, get_category_link($goxs_cat[0]));
        }
        $crumbs[] = array(goxs_crumb_name());
        echo goxs_page_top($crumbs, get_the_title(), goxs_post_lead());
        ?>
    <article <?php post_class('goxs-slab goxs-reading'); ?>>
        <?php if (has_post_thumbnail()) : ?>
            <figure class="goxs-reading-facade"><?php the_post_thumbnail('large', array('loading' => 'eager', 'fetchpriority' => 'high')); ?></figure>
        <?php endif; ?>
        <div class="goxs-wording"><?php the_content(); ?></div>
        <?php wp_link_pages(); ?>
        <?php echo goxs_post_match_strip(get_the_ID()); ?>
        <p class="goxs-reading-data">Đăng <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y')); ?></time> · <?php the_author(); ?><?php echo get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('d/m/Y')) : ''; ?></p>
        <?php the_tags('<p class="goxs-tagset">', '', '</p>'); ?>
    </article>
        <?php
        $related = new WP_Query(array('posts_per_page' => 4, 'post__not_in' => array(get_the_ID()), 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'category__in' => wp_list_pluck($goxs_cat, 'term_id')));
        if ($related->have_posts()) :
            echo '<h2 class="goxs-subline">Bài viết liên quan</h2><div class="goxs-pieces">';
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
    <aside class="goxs-column"><?php echo goxs_post_match_panel(get_the_ID()); ?><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
