<?php
defined('ABSPATH') || exit;
$gocu_cat = get_the_category();
?>
<article <?php post_class('gocu-record'); ?>>
    <a class="gocu-record-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $gocu_first = !isset($GLOBALS['gocu_card_n']) && ($GLOBALS['gocu_card_n'] = 1);
            the_post_thumbnail('gocu-block', $gocu_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="gocu-record-ph">' . gocu_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="gocu-record-content">
        <?php if ($gocu_cat) : ?><a class="gocu-record-topic" href="<?php echo esc_url(get_category_link($gocu_cat[0])); ?>"><?php echo esc_html($gocu_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="gocu-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
