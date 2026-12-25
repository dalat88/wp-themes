<?php
defined('ABSPATH') || exit;
$skdc_cat = get_the_category();
?>
<article <?php post_class('skdc-record'); ?>>
    <a class="skdc-record-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $skdc_first = !isset($GLOBALS['skdc_card_n']) && ($GLOBALS['skdc_card_n'] = 1);
            the_post_thumbnail('skdc-compartment', $skdc_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="skdc-record-ph">' . skdc_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="skdc-record-bulk">
        <?php if ($skdc_cat) : ?><a class="skdc-record-genre" href="<?php echo esc_url(get_category_link($skdc_cat[0])); ?>"><?php echo esc_html($skdc_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="skdc-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
