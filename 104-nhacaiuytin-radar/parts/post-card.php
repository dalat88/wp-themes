<?php
defined('ABSPATH') || exit;
$utra_cat = get_the_category();
?>
<article <?php post_class('utra-writing'); ?>>
    <a class="utra-writing-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $utra_first = !isset($GLOBALS['utra_card_n']) && ($GLOBALS['utra_card_n'] = 1);
            the_post_thumbnail('utra-block', $utra_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="utra-writing-ph">' . utra_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="utra-writing-core">
        <?php if ($utra_cat) : ?><a class="utra-writing-kind" href="<?php echo esc_url(get_category_link($utra_cat[0])); ?>"><?php echo esc_html($utra_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="utra-writing-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
