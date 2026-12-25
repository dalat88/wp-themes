<?php
defined('ABSPATH') || exit;
$bdtn_cat = get_the_category();
?>
<article <?php post_class('bdtn-essay'); ?>>
    <a class="bdtn-essay-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bdtn_first = !isset($GLOBALS['bdtn_card_n']) && ($GLOBALS['bdtn_card_n'] = 1);
            the_post_thumbnail('bdtn-frame', $bdtn_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bdtn-essay-ph">' . bdtn_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bdtn-essay-core">
        <?php if ($bdtn_cat) : ?><a class="bdtn-essay-category" href="<?php echo esc_url(get_category_link($bdtn_cat[0])); ?>"><?php echo esc_html($bdtn_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bdtn-essay-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
