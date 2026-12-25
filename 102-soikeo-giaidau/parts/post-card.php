<?php
defined('ABSPATH') || exit;
$skgd_cat = get_the_category();
?>
<article <?php post_class('skgd-piece'); ?>>
    <a class="skgd-piece-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $skgd_first = !isset($GLOBALS['skgd_card_n']) && ($GLOBALS['skgd_card_n'] = 1);
            the_post_thumbnail('skgd-tray', $skgd_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="skgd-piece-ph">' . skgd_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="skgd-piece-middle">
        <?php if ($skgd_cat) : ?><a class="skgd-piece-section" href="<?php echo esc_url(get_category_link($skgd_cat[0])); ?>"><?php echo esc_html($skgd_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="skgd-piece-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
