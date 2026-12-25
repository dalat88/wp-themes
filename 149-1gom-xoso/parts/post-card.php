<?php
defined('ABSPATH') || exit;
$goxs_cat = get_the_category();
?>
<article <?php post_class('goxs-piece'); ?>>
    <a class="goxs-piece-thumbpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $goxs_first = !isset($GLOBALS['goxs_card_n']) && ($GLOBALS['goxs_card_n'] = 1);
            the_post_thumbnail('goxs-slab', $goxs_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="goxs-piece-ph">' . goxs_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="goxs-piece-core">
        <?php if ($goxs_cat) : ?><a class="goxs-piece-classbox" href="<?php echo esc_url(get_category_link($goxs_cat[0])); ?>"><?php echo esc_html($goxs_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="goxs-piece-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
