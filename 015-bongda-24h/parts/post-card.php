<?php
defined('ABSPATH') || exit;
$bdhh_cat = get_the_category();
?>
<article <?php post_class('bdhh-piece'); ?>>
    <a class="bdhh-piece-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bdhh_first = !isset($GLOBALS['bdhh_card_n']) && ($GLOBALS['bdhh_card_n'] = 1);
            the_post_thumbnail('bdhh-block', $bdhh_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bdhh-piece-ph">' . bdhh_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bdhh-piece-inner">
        <?php if ($bdhh_cat) : ?><a class="bdhh-piece-classbox" href="<?php echo esc_url(get_category_link($bdhh_cat[0])); ?>"><?php echo esc_html($bdhh_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bdhh-piece-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
