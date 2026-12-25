<?php
defined('ABSPATH') || exit;
$tlh_cat = get_the_category();
?>
<article <?php post_class('tlh-article'); ?>>
    <a class="tlh-article-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $tlh_first = !isset($GLOBALS['tlh_card_n']) && ($GLOBALS['tlh_card_n'] = 1);
            the_post_thumbnail('tlh-tray', $tlh_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="tlh-article-ph">' . tlh_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="tlh-article-inner">
        <?php if ($tlh_cat) : ?><a class="tlh-article-section" href="<?php echo esc_url(get_category_link($tlh_cat[0])); ?>"><?php echo esc_html($tlh_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="tlh-article-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
