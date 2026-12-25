<?php
defined('ABSPATH') || exit;
$knp_cat = get_the_category();
?>
<article <?php post_class('knp-writing'); ?>>
    <a class="knp-writing-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $knp_first = !isset($GLOBALS['knp_card_n']) && ($GLOBALS['knp_card_n'] = 1);
            the_post_thumbnail('knp-section', $knp_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="knp-writing-ph">' . knp_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="knp-writing-content">
        <?php if ($knp_cat) : ?><a class="knp-writing-kind" href="<?php echo esc_url(get_category_link($knp_cat[0])); ?>"><?php echo esc_html($knp_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="knp-writing-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
