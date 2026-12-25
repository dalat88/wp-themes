<?php
defined('ABSPATH') || exit;
$bzvi_cat = get_the_category();
?>
<article <?php post_class('bzvi-writing'); ?>>
    <a class="bzvi-writing-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bzvi_first = !isset($GLOBALS['bzvi_card_n']) && ($GLOBALS['bzvi_card_n'] = 1);
            the_post_thumbnail('bzvi-tray', $bzvi_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bzvi-writing-ph">' . bzvi_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bzvi-writing-inner">
        <?php if ($bzvi_cat) : ?><a class="bzvi-writing-kind" href="<?php echo esc_url(get_category_link($bzvi_cat[0])); ?>"><?php echo esc_html($bzvi_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bzvi-writing-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
