<?php
defined('ABSPATH') || exit;
$gosc_cat = get_the_category();
?>
<article <?php post_class('gosc-essay'); ?>>
    <a class="gosc-essay-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $gosc_first = !isset($GLOBALS['gosc_card_n']) && ($GLOBALS['gosc_card_n'] = 1);
            the_post_thumbnail('gosc-unit', $gosc_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="gosc-essay-ph">' . gosc_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="gosc-essay-bulk">
        <?php if ($gosc_cat) : ?><a class="gosc-essay-category" href="<?php echo esc_url(get_category_link($gosc_cat[0])); ?>"><?php echo esc_html($gosc_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="gosc-essay-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
