<?php
defined('ABSPATH') || exit;
$kztg_cat = get_the_category();
?>
<article <?php post_class('kztg-writing'); ?>>
    <a class="kztg-writing-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kztg_first = !isset($GLOBALS['kztg_card_n']) && ($GLOBALS['kztg_card_n'] = 1);
            the_post_thumbnail('kztg-pane', $kztg_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kztg-writing-ph">' . kztg_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kztg-writing-inner">
        <?php if ($kztg_cat) : ?><a class="kztg-writing-genre" href="<?php echo esc_url(get_category_link($kztg_cat[0])); ?>"><?php echo esc_html($kztg_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kztg-writing-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
