<?php
defined('ABSPATH') || exit;
$bdp_cat = get_the_category();
?>
<article <?php post_class('bdp-record'); ?>>
    <a class="bdp-record-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bdp_first = !isset($GLOBALS['bdp_card_n']) && ($GLOBALS['bdp_card_n'] = 1);
            the_post_thumbnail('bdp-compartment', $bdp_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bdp-record-ph">' . bdp_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bdp-record-bulk">
        <?php if ($bdp_cat) : ?><a class="bdp-record-genre" href="<?php echo esc_url(get_category_link($bdp_cat[0])); ?>"><?php echo esc_html($bdp_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bdp-record-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
