<?php
defined('ABSPATH') || exit;
$skts_cat = get_the_category();
?>
<article <?php post_class('skts-record'); ?>>
    <a class="skts-record-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $skts_first = !isset($GLOBALS['skts_card_n']) && ($GLOBALS['skts_card_n'] = 1);
            the_post_thumbnail('skts-slab', $skts_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="skts-record-ph">' . skts_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="skts-record-content">
        <?php if ($skts_cat) : ?><a class="skts-record-category" href="<?php echo esc_url(get_category_link($skts_cat[0])); ?>"><?php echo esc_html($skts_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="skts-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
