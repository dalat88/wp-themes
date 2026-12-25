<?php
defined('ABSPATH') || exit;
$utng_cat = get_the_category();
?>
<article <?php post_class('utng-writing'); ?>>
    <a class="utng-writing-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $utng_first = !isset($GLOBALS['utng_card_n']) && ($GLOBALS['utng_card_n'] = 1);
            the_post_thumbnail('utng-tray', $utng_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="utng-writing-ph">' . utng_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="utng-writing-core">
        <?php if ($utng_cat) : ?><a class="utng-writing-classbox" href="<?php echo esc_url(get_category_link($utng_cat[0])); ?>"><?php echo esc_html($utng_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="utng-writing-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
