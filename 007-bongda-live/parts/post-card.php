<?php
defined('ABSPATH') || exit;
$bdlv_cat = get_the_category();
?>
<article <?php post_class('bdlv-essay'); ?>>
    <a class="bdlv-essay-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bdlv_first = !isset($GLOBALS['bdlv_card_n']) && ($GLOBALS['bdlv_card_n'] = 1);
            the_post_thumbnail('bdlv-tray', $bdlv_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bdlv-essay-ph">' . bdlv_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bdlv-essay-middle">
        <?php if ($bdlv_cat) : ?><a class="bdlv-essay-genre" href="<?php echo esc_url(get_category_link($bdlv_cat[0])); ?>"><?php echo esc_html($bdlv_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bdlv-essay-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
