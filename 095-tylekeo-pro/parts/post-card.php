<?php
defined('ABSPATH') || exit;
$tlp_cat = get_the_category();
?>
<article <?php post_class('tlp-piece'); ?>>
    <a class="tlp-piece-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $tlp_first = !isset($GLOBALS['tlp_card_n']) && ($GLOBALS['tlp_card_n'] = 1);
            the_post_thumbnail('tlp-pane', $tlp_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="tlp-piece-ph">' . tlp_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="tlp-piece-inner">
        <?php if ($tlp_cat) : ?><a class="tlp-piece-classbox" href="<?php echo esc_url(get_category_link($tlp_cat[0])); ?>"><?php echo esc_html($tlp_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="tlp-piece-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
