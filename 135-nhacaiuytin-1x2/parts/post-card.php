<?php
defined('ABSPATH') || exit;
$utmw_cat = get_the_category();
?>
<article <?php post_class('utmw-article'); ?>>
    <a class="utmw-article-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $utmw_first = !isset($GLOBALS['utmw_card_n']) && ($GLOBALS['utmw_card_n'] = 1);
            the_post_thumbnail('utmw-frame', $utmw_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="utmw-article-ph">' . utmw_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="utmw-article-core">
        <?php if ($utmw_cat) : ?><a class="utmw-article-classbox" href="<?php echo esc_url(get_category_link($utmw_cat[0])); ?>"><?php echo esc_html($utmw_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="utmw-article-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
