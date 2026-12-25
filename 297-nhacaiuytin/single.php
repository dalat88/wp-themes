<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $ncu_cat = get_the_category();
    ?>
<div class="ncu-outer ncu-mesh">
    <div class="ncu-listfeed">
        <?php
        $crumbs = array(array('Tin tức', ncu_url('news')));
        if ($ncu_cat) {
            $crumbs[] = array($ncu_cat[0]->name, get_category_link($ncu_cat[0]));
        }
        $crumbs[] = array(ncu_crumb_name());
        echo ncu_page_top($crumbs, get_the_title(), ncu_post_lead());
        ?>
    <article <?php post_class('ncu-pane ncu-textbody'); ?>>
        <?php if (has_post_thumbnail()) : ?>
            <figure class="ncu-textbody-jacket"><?php the_post_thumbnail('large', array('loading' => 'eager', 'fetchpriority' => 'high')); ?></figure>
        <?php endif; ?>
        <div class="ncu-wording"><?php the_content(); ?></div>
        <?php wp_link_pages(); ?>
        <?php echo ncu_post_match_strip(get_the_ID()); ?>
        <p class="ncu-textbody-detail">Đăng <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y')); ?></time> · <?php the_author(); ?><?php echo get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('d/m/Y')) : ''; ?></p>
        <?php the_tags('<p class="ncu-tagset">', '', '</p>'); ?>
    </article>
        <?php
        $related = new WP_Query(array('posts_per_page' => 4, 'post__not_in' => array(get_the_ID()), 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'category__in' => wp_list_pluck($ncu_cat, 'term_id')));
        if ($related->have_posts()) :
            echo '<h2 class="ncu-undertitle">Bài viết liên quan</h2><div class="ncu-newsitems">';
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
    <aside class="ncu-column"><?php echo ncu_post_match_panel(get_the_ID()); ?><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
