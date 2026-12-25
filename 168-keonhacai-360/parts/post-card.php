<?php
defined('ABSPATH') || exit;
$knts_cat = get_the_category();
?>
<article <?php post_class('knts-essay'); ?>>
    <a class="knts-essay-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $knts_first = !isset($GLOBALS['knts_card_n']) && ($GLOBALS['knts_card_n'] = 1);
            the_post_thumbnail('knts-shelf', $knts_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="knts-essay-ph">' . knts_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="knts-essay-content">
        <?php if ($knts_cat) : ?><a class="knts-essay-topic" href="<?php echo esc_url(get_category_link($knts_cat[0])); ?>"><?php echo esc_html($knts_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="knts-essay-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
