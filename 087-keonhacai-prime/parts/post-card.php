<?php
defined('ABSPATH') || exit;
$knpr_cat = get_the_category();
?>
<article <?php post_class('knpr-piece'); ?>>
    <a class="knpr-piece-thumbpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $knpr_first = !isset($GLOBALS['knpr_card_n']) && ($GLOBALS['knpr_card_n'] = 1);
            the_post_thumbnail('knpr-slab', $knpr_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="knpr-piece-ph">' . knpr_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="knpr-piece-core">
        <?php if ($knpr_cat) : ?><a class="knpr-piece-category" href="<?php echo esc_url(get_category_link($knpr_cat[0])); ?>"><?php echo esc_html($knpr_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="knpr-piece-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
