<?php
defined('ABSPATH') || exit;
$skmw_cat = get_the_category();
?>
<article <?php post_class('skmw-essay'); ?>>
    <a class="skmw-essay-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $skmw_first = !isset($GLOBALS['skmw_card_n']) && ($GLOBALS['skmw_card_n'] = 1);
            the_post_thumbnail('skmw-frame', $skmw_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="skmw-essay-ph">' . skmw_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="skmw-essay-middle">
        <?php if ($skmw_cat) : ?><a class="skmw-essay-kind" href="<?php echo esc_url(get_category_link($skmw_cat[0])); ?>"><?php echo esc_html($skmw_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="skmw-essay-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
