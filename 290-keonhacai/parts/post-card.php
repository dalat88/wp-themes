<?php
defined('ABSPATH') || exit;
$knc_cat = get_the_category();
?>
<article <?php post_class('knc-writing'); ?>>
    <a class="knc-writing-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $knc_first = !isset($GLOBALS['knc_card_n']) && ($GLOBALS['knc_card_n'] = 1);
            the_post_thumbnail('knc-compartment', $knc_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="knc-writing-ph">' . knc_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="knc-writing-content">
        <?php if ($knc_cat) : ?><a class="knc-writing-category" href="<?php echo esc_url(get_category_link($knc_cat[0])); ?>"><?php echo esc_html($knc_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="knc-writing-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
