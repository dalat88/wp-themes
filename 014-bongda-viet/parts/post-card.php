<?php
defined('ABSPATH') || exit;
$bdvn_cat = get_the_category();
?>
<article <?php post_class('bdvn-writing'); ?>>
    <a class="bdvn-writing-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bdvn_first = !isset($GLOBALS['bdvn_card_n']) && ($GLOBALS['bdvn_card_n'] = 1);
            the_post_thumbnail('bdvn-slab', $bdvn_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bdvn-writing-ph">' . bdvn_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bdvn-writing-content">
        <?php if ($bdvn_cat) : ?><a class="bdvn-writing-category" href="<?php echo esc_url(get_category_link($bdvn_cat[0])); ?>"><?php echo esc_html($bdvn_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bdvn-writing-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
