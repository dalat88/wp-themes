<?php
defined('ABSPATH') || exit;
$knlv_cat = get_the_category();
?>
<article <?php post_class('knlv-article'); ?>>
    <a class="knlv-article-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $knlv_first = !isset($GLOBALS['knlv_card_n']) && ($GLOBALS['knlv_card_n'] = 1);
            the_post_thumbnail('knlv-shelf', $knlv_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="knlv-article-ph">' . knlv_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="knlv-article-core">
        <?php if ($knlv_cat) : ?><a class="knlv-article-category" href="<?php echo esc_url(get_category_link($knlv_cat[0])); ?>"><?php echo esc_html($knlv_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="knlv-article-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
