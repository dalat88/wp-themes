<?php
defined('ABSPATH') || exit;
$ps_cat = get_the_category();
?>
<article <?php post_class('ps-record'); ?>>
    <a class="ps-record-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $ps_first = !isset($GLOBALS['ps_card_n']) && ($GLOBALS['ps_card_n'] = 1);
            the_post_thumbnail('ps-slab', $ps_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="ps-record-ph">' . ps_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="ps-record-inner">
        <?php if ($ps_cat) : ?><a class="ps-record-topic" href="<?php echo esc_url(get_category_link($ps_cat[0])); ?>"><?php echo esc_html($ps_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="ps-record-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
