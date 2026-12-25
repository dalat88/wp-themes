<?php
defined('ABSPATH') || exit;
$bdtv_cat = get_the_category();
?>
<article <?php post_class('bdtv-writing'); ?>>
    <a class="bdtv-writing-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bdtv_first = !isset($GLOBALS['bdtv_card_n']) && ($GLOBALS['bdtv_card_n'] = 1);
            the_post_thumbnail('bdtv-frame', $bdtv_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bdtv-writing-ph">' . bdtv_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bdtv-writing-middle">
        <?php if ($bdtv_cat) : ?><a class="bdtv-writing-category" href="<?php echo esc_url(get_category_link($bdtv_cat[0])); ?>"><?php echo esc_html($bdtv_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bdtv-writing-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
