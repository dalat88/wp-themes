<?php
defined('ABSPATH') || exit;
$gost_cat = get_the_category();
?>
<article <?php post_class('gost-writing'); ?>>
    <a class="gost-writing-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $gost_first = !isset($GLOBALS['gost_card_n']) && ($GLOBALS['gost_card_n'] = 1);
            the_post_thumbnail('gost-unit', $gost_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="gost-writing-ph">' . gost_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="gost-writing-core">
        <?php if ($gost_cat) : ?><a class="gost-writing-topic" href="<?php echo esc_url(get_category_link($gost_cat[0])); ?>"><?php echo esc_html($gost_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="gost-writing-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
