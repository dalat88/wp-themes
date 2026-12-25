<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $goli_cat = get_the_category();
    ?>
<div class="goli-container goli-gridbox">
    <div class="goli-flow">
        <?php
        $crumbs = array(array('Tin tức', goli_url('news')));
        if ($goli_cat) {
            $crumbs[] = array($goli_cat[0]->name, get_category_link($goli_cat[0]));
        }
        $crumbs[] = array(goli_crumb_name());
        echo goli_page_top($crumbs, get_the_title(), goli_post_lead());
        ?>
    <article <?php post_class('goli-block goli-chronicle'); ?>>
        <?php if (has_post_thumbnail()) : ?>
            <figure class="goli-chronicle-jacket"><?php the_post_thumbnail('large', array('loading' => 'eager', 'fetchpriority' => 'high')); ?></figure>
        <?php endif; ?>
        <div class="goli-prose"><?php the_content(); ?></div>
        <?php wp_link_pages(); ?>
        <?php echo goli_post_match_strip(get_the_ID()); ?>
        <p class="goli-chronicle-detail">Đăng <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y')); ?></time> · <?php the_author(); ?><?php echo get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('d/m/Y')) : ''; ?></p>
        <?php the_tags('<p class="goli-tagset">', '', '</p>'); ?>
    </article>
        <?php
        $related = new WP_Query(array('posts_per_page' => 4, 'post__not_in' => array(get_the_ID()), 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'category__in' => wp_list_pluck($goli_cat, 'term_id')));
        if ($related->have_posts()) :
            echo '<h2 class="goli-subtopic">Bài viết liên quan</h2><div class="goli-writeups">';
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
    <aside class="goli-pillar"><?php echo goli_post_match_panel(get_the_ID()); ?><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
