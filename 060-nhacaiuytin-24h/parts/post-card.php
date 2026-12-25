<?php
defined('ABSPATH') || exit;
$nch_cat = get_the_category();
?>
<article <?php post_class('nch-piece'); ?>>
    <a class="nch-piece-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $nch_first = !isset($GLOBALS['nch_card_n']) && ($GLOBALS['nch_card_n'] = 1);
            the_post_thumbnail('nch-sheet', $nch_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="nch-piece-ph">' . nch_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="nch-piece-core">
        <?php if ($nch_cat) : ?><a class="nch-piece-kind" href="<?php echo esc_url(get_category_link($nch_cat[0])); ?>"><?php echo esc_html($nch_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="nch-piece-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
