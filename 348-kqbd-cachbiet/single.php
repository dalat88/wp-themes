<?php
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $kzca_cat = get_the_category();
    ?>
<div class="kzca-outer kzca-lattice">
    <div class="kzca-channel">
        <?php
        $crumbs = array(array('Tin tức', kzca_url('news')));
        if ($kzca_cat) {
            $crumbs[] = array($kzca_cat[0]->name, get_category_link($kzca_cat[0]));
        }
        $crumbs[] = array(kzca_crumb_name());
        echo kzca_page_top($crumbs, get_the_title(), kzca_post_lead());
        ?>
    <article <?php post_class('kzca-section kzca-article'); ?>>
        <?php if (has_post_thumbnail()) : ?>
            <figure class="kzca-article-jacket"><?php the_post_thumbnail('large', array('loading' => 'eager', 'fetchpriority' => 'high')); ?></figure>
        <?php endif; ?>
        <div class="kzca-wording"><?php the_content(); ?></div>
        <?php wp_link_pages(); ?>
        <?php echo kzca_post_match_strip(get_the_ID()); ?>
        <p class="kzca-article-about">Đăng <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y')); ?></time> · <?php the_author(); ?><?php echo get_the_modified_date('U') > get_the_date('U') + HOUR_IN_SECONDS ? ' · Cập nhật ' . esc_html(get_the_modified_date('d/m/Y')) : ''; ?></p>
        <?php the_tags('<p class="kzca-keywords">', '', '</p>'); ?>
    </article>
        <?php
        $related = new WP_Query(array('posts_per_page' => 4, 'post__not_in' => array(get_the_ID()), 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'category__in' => wp_list_pluck($kzca_cat, 'term_id')));
        if ($related->have_posts()) :
            echo '<h2 class="kzca-subline">Bài viết liên quan</h2><div class="kzca-articles">';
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
    <aside class="kzca-pillar"><?php echo kzca_post_match_panel(get_the_ID()); ?><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
    <?php
endwhile;
get_footer();
