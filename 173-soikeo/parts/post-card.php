<?php
defined('ABSPATH') || exit;
$skb_cat = get_the_category();
?>
<article <?php post_class('skb-record'); ?>>
    <a class="skb-record-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $skb_first = !isset($GLOBALS['skb_card_n']) && ($GLOBALS['skb_card_n'] = 1);
            the_post_thumbnail('skb-slab', $skb_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="skb-record-ph">' . skb_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="skb-record-middle">
        <?php if ($skb_cat) : ?><a class="skb-record-kind" href="<?php echo esc_url(get_category_link($skb_cat[0])); ?>"><?php echo esc_html($skb_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="skb-record-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
