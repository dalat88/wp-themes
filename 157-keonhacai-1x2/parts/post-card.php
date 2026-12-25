<?php
defined('ABSPATH') || exit;
$knmw_cat = get_the_category();
?>
<article <?php post_class('knmw-article'); ?>>
    <a class="knmw-article-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $knmw_first = !isset($GLOBALS['knmw_card_n']) && ($GLOBALS['knmw_card_n'] = 1);
            the_post_thumbnail('knmw-slab', $knmw_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="knmw-article-ph">' . knmw_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="knmw-article-middle">
        <?php if ($knmw_cat) : ?><a class="knmw-article-category" href="<?php echo esc_url(get_category_link($knmw_cat[0])); ?>"><?php echo esc_html($knmw_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="knmw-article-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
