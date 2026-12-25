<?php
defined('ABSPATH') || exit;
$utlv_cat = get_the_category();
?>
<article <?php post_class('utlv-writing'); ?>>
    <a class="utlv-writing-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $utlv_first = !isset($GLOBALS['utlv_card_n']) && ($GLOBALS['utlv_card_n'] = 1);
            the_post_thumbnail('utlv-unit', $utlv_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="utlv-writing-ph">' . utlv_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="utlv-writing-core">
        <?php if ($utlv_cat) : ?><a class="utlv-writing-kind" href="<?php echo esc_url(get_category_link($utlv_cat[0])); ?>"><?php echo esc_html($utlv_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="utlv-writing-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
