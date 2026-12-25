<?php
defined('ABSPATH') || exit;
$skn_cat = get_the_category();
?>
<article <?php post_class('skn-essay'); ?>>
    <a class="skn-essay-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $skn_first = !isset($GLOBALS['skn_card_n']) && ($GLOBALS['skn_card_n'] = 1);
            the_post_thumbnail('skn-module', $skn_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="skn-essay-ph">' . skn_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="skn-essay-inner">
        <?php if ($skn_cat) : ?><a class="skn-essay-classbox" href="<?php echo esc_url(get_category_link($skn_cat[0])); ?>"><?php echo esc_html($skn_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="skn-essay-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
