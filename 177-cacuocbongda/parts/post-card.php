<?php
defined('ABSPATH') || exit;
$ccb_cat = get_the_category();
?>
<article <?php post_class('ccb-record'); ?>>
    <a class="ccb-record-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $ccb_first = !isset($GLOBALS['ccb_card_n']) && ($GLOBALS['ccb_card_n'] = 1);
            the_post_thumbnail('ccb-pane', $ccb_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="ccb-record-ph">' . ccb_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="ccb-record-bulk">
        <?php if ($ccb_cat) : ?><a class="ccb-record-topic" href="<?php echo esc_url(get_category_link($ccb_cat[0])); ?>"><?php echo esc_html($ccb_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="ccb-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
