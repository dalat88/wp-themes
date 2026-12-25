<?php
defined('ABSPATH') || exit;
$skvd_cat = get_the_category();
?>
<article <?php post_class('skvd-record'); ?>>
    <a class="skvd-record-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $skvd_first = !isset($GLOBALS['skvd_card_n']) && ($GLOBALS['skvd_card_n'] = 1);
            the_post_thumbnail('skvd-section', $skvd_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="skvd-record-ph">' . skvd_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="skvd-record-core">
        <?php if ($skvd_cat) : ?><a class="skvd-record-genre" href="<?php echo esc_url(get_category_link($skvd_cat[0])); ?>"><?php echo esc_html($skvd_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="skvd-record-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
