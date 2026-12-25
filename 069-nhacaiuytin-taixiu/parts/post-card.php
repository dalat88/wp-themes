<?php
defined('ABSPATH') || exit;
$utou_cat = get_the_category();
?>
<article <?php post_class('utou-essay'); ?>>
    <a class="utou-essay-thumbpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $utou_first = !isset($GLOBALS['utou_card_n']) && ($GLOBALS['utou_card_n'] = 1);
            the_post_thumbnail('utou-module', $utou_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="utou-essay-ph">' . utou_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="utou-essay-core">
        <?php if ($utou_cat) : ?><a class="utou-essay-classbox" href="<?php echo esc_url(get_category_link($utou_cat[0])); ?>"><?php echo esc_html($utou_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="utou-essay-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
