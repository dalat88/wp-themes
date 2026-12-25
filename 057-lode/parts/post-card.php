<?php
defined('ABSPATH') || exit;
$lde_cat = get_the_category();
?>
<article <?php post_class('lde-piece'); ?>>
    <a class="lde-piece-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $lde_first = !isset($GLOBALS['lde_card_n']) && ($GLOBALS['lde_card_n'] = 1);
            the_post_thumbnail('lde-section', $lde_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="lde-piece-ph">' . lde_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="lde-piece-middle">
        <?php if ($lde_cat) : ?><a class="lde-piece-genre" href="<?php echo esc_url(get_category_link($lde_cat[0])); ?>"><?php echo esc_html($lde_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="lde-piece-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
