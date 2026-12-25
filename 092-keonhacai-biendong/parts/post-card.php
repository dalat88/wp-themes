<?php
defined('ABSPATH') || exit;
$knbd_cat = get_the_category();
?>
<article <?php post_class('knbd-essay'); ?>>
    <a class="knbd-essay-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $knbd_first = !isset($GLOBALS['knbd_card_n']) && ($GLOBALS['knbd_card_n'] = 1);
            the_post_thumbnail('knbd-module', $knbd_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="knbd-essay-ph">' . knbd_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="knbd-essay-inner">
        <?php if ($knbd_cat) : ?><a class="knbd-essay-classbox" href="<?php echo esc_url(get_category_link($knbd_cat[0])); ?>"><?php echo esc_html($knbd_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="knbd-essay-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
