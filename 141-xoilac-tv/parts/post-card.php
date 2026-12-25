<?php
defined('ABSPATH') || exit;
$xlt_cat = get_the_category();
?>
<article <?php post_class('xlt-article'); ?>>
    <a class="xlt-article-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $xlt_first = !isset($GLOBALS['xlt_card_n']) && ($GLOBALS['xlt_card_n'] = 1);
            the_post_thumbnail('xlt-shelf', $xlt_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="xlt-article-ph">' . xlt_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="xlt-article-bulk">
        <?php if ($xlt_cat) : ?><a class="xlt-article-genre" href="<?php echo esc_url(get_category_link($xlt_cat[0])); ?>"><?php echo esc_html($xlt_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="xlt-article-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
