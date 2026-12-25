<?php
defined('ABSPATH') || exit;
$utdc_cat = get_the_category();
?>
<article <?php post_class('utdc-article'); ?>>
    <a class="utdc-article-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $utdc_first = !isset($GLOBALS['utdc_card_n']) && ($GLOBALS['utdc_card_n'] = 1);
            the_post_thumbnail('utdc-module', $utdc_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="utdc-article-ph">' . utdc_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="utdc-article-middle">
        <?php if ($utdc_cat) : ?><a class="utdc-article-genre" href="<?php echo esc_url(get_category_link($utdc_cat[0])); ?>"><?php echo esc_html($utdc_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="utdc-article-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
