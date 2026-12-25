<?php
defined('ABSPATH') || exit;
$kzng_cat = get_the_category();
?>
<article <?php post_class('kzng-record'); ?>>
    <a class="kzng-record-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kzng_first = !isset($GLOBALS['kzng_card_n']) && ($GLOBALS['kzng_card_n'] = 1);
            the_post_thumbnail('kzng-sheet', $kzng_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kzng-record-ph">' . kzng_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kzng-record-bulk">
        <?php if ($kzng_cat) : ?><a class="kzng-record-category" href="<?php echo esc_url(get_category_link($kzng_cat[0])); ?>"><?php echo esc_html($kzng_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kzng-record-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
