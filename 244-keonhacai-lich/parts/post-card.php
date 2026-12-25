<?php
defined('ABSPATH') || exit;
$knli_cat = get_the_category();
?>
<article <?php post_class('knli-piece'); ?>>
    <a class="knli-piece-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $knli_first = !isset($GLOBALS['knli_card_n']) && ($GLOBALS['knli_card_n'] = 1);
            the_post_thumbnail('knli-frame', $knli_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="knli-piece-ph">' . knli_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="knli-piece-inner">
        <?php if ($knli_cat) : ?><a class="knli-piece-category" href="<?php echo esc_url(get_category_link($knli_cat[0])); ?>"><?php echo esc_html($knli_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="knli-piece-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
