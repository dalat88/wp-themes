<?php
defined('ABSPATH') || exit;
$nwg_cat = get_the_category();
?>
<article <?php post_class('nwg-record'); ?>>
    <a class="nwg-record-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $nwg_first = !isset($GLOBALS['nwg_card_n']) && ($GLOBALS['nwg_card_n'] = 1);
            the_post_thumbnail('nwg-shelf', $nwg_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="nwg-record-ph">' . nwg_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="nwg-record-middle">
        <?php if ($nwg_cat) : ?><a class="nwg-record-classbox" href="<?php echo esc_url(get_category_link($nwg_cat[0])); ?>"><?php echo esc_html($nwg_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="nwg-record-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
