<?php
defined('ABSPATH') || exit;
$goar_cat = get_the_category();
?>
<article <?php post_class('goar-record'); ?>>
    <a class="goar-record-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $goar_first = !isset($GLOBALS['goar_card_n']) && ($GLOBALS['goar_card_n'] = 1);
            the_post_thumbnail('goar-shelf', $goar_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="goar-record-ph">' . goar_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="goar-record-core">
        <?php if ($goar_cat) : ?><a class="goar-record-classbox" href="<?php echo esc_url(get_category_link($goar_cat[0])); ?>"><?php echo esc_html($goar_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="goar-record-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
