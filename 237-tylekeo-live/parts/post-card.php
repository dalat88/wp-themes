<?php
defined('ABSPATH') || exit;
$tll_cat = get_the_category();
?>
<article <?php post_class('tll-essay'); ?>>
    <a class="tll-essay-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $tll_first = !isset($GLOBALS['tll_card_n']) && ($GLOBALS['tll_card_n'] = 1);
            the_post_thumbnail('tll-slab', $tll_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="tll-essay-ph">' . tll_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="tll-essay-middle">
        <?php if ($tll_cat) : ?><a class="tll-essay-kind" href="<?php echo esc_url(get_category_link($tll_cat[0])); ?>"><?php echo esc_html($tll_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="tll-essay-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
