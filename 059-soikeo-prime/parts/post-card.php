<?php
defined('ABSPATH') || exit;
$skpr_cat = get_the_category();
?>
<article <?php post_class('skpr-essay'); ?>>
    <a class="skpr-essay-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $skpr_first = !isset($GLOBALS['skpr_card_n']) && ($GLOBALS['skpr_card_n'] = 1);
            the_post_thumbnail('skpr-unit', $skpr_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="skpr-essay-ph">' . skpr_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="skpr-essay-content">
        <?php if ($skpr_cat) : ?><a class="skpr-essay-category" href="<?php echo esc_url(get_category_link($skpr_cat[0])); ?>"><?php echo esc_html($skpr_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="skpr-essay-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
