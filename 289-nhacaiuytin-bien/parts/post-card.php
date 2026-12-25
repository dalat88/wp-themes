<?php
defined('ABSPATH') || exit;
$utbi_cat = get_the_category();
?>
<article <?php post_class('utbi-essay'); ?>>
    <a class="utbi-essay-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $utbi_first = !isset($GLOBALS['utbi_card_n']) && ($GLOBALS['utbi_card_n'] = 1);
            the_post_thumbnail('utbi-compartment', $utbi_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="utbi-essay-ph">' . utbi_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="utbi-essay-core">
        <?php if ($utbi_cat) : ?><a class="utbi-essay-classbox" href="<?php echo esc_url(get_category_link($utbi_cat[0])); ?>"><?php echo esc_html($utbi_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="utbi-essay-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
