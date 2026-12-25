<?php
defined('ABSPATH') || exit;
$knl_cat = get_the_category();
?>
<article <?php post_class('knl-essay'); ?>>
    <a class="knl-essay-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $knl_first = !isset($GLOBALS['knl_card_n']) && ($GLOBALS['knl_card_n'] = 1);
            the_post_thumbnail('knl-unit', $knl_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="knl-essay-ph">' . knl_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="knl-essay-content">
        <?php if ($knl_cat) : ?><a class="knl-essay-classbox" href="<?php echo esc_url(get_category_link($knl_cat[0])); ?>"><?php echo esc_html($knl_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="knl-essay-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
