<?php
defined('ABSPATH') || exit;
$skra_cat = get_the_category();
?>
<article <?php post_class('skra-article'); ?>>
    <a class="skra-article-thumbpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $skra_first = !isset($GLOBALS['skra_card_n']) && ($GLOBALS['skra_card_n'] = 1);
            the_post_thumbnail('skra-tray', $skra_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="skra-article-ph">' . skra_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="skra-article-bulk">
        <?php if ($skra_cat) : ?><a class="skra-article-genre" href="<?php echo esc_url(get_category_link($skra_cat[0])); ?>"><?php echo esc_html($skra_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="skra-article-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
