<?php
defined('ABSPATH') || exit;
$knah_cat = get_the_category();
?>
<article <?php post_class('knah-piece'); ?>>
    <a class="knah-piece-thumbpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $knah_first = !isset($GLOBALS['knah_card_n']) && ($GLOBALS['knah_card_n'] = 1);
            the_post_thumbnail('knah-shelf', $knah_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="knah-piece-ph">' . knah_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="knah-piece-inner">
        <?php if ($knah_cat) : ?><a class="knah-piece-section" href="<?php echo esc_url(get_category_link($knah_cat[0])); ?>"><?php echo esc_html($knah_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="knah-piece-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
