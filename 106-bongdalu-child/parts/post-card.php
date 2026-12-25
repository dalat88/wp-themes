<?php
defined('ABSPATH') || exit;
$bdl_cat = get_the_category();
?>
<article <?php post_class('bdl-article'); ?>>
    <a class="bdl-article-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bdl_first = !isset($GLOBALS['bdl_card_n']) && ($GLOBALS['bdl_card_n'] = 1);
            the_post_thumbnail('bdl-shelf', $bdl_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bdl-article-ph">' . bdl_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bdl-article-inner">
        <?php if ($bdl_cat) : ?><a class="bdl-article-genre" href="<?php echo esc_url(get_category_link($bdl_cat[0])); ?>"><?php echo esc_html($bdl_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bdl-article-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
