<?php
defined('ABSPATH') || exit;
$knk_cat = get_the_category();
?>
<article <?php post_class('knk-writing'); ?>>
    <a class="knk-writing-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $knk_first = !isset($GLOBALS['knk_card_n']) && ($GLOBALS['knk_card_n'] = 1);
            the_post_thumbnail('knk-sheet', $knk_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="knk-writing-ph">' . knk_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="knk-writing-middle">
        <?php if ($knk_cat) : ?><a class="knk-writing-genre" href="<?php echo esc_url(get_category_link($knk_cat[0])); ?>"><?php echo esc_html($knk_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="knk-writing-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
