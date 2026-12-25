<?php
defined('ABSPATH') || exit;
$tls_cat = get_the_category();
?>
<article <?php post_class('tls-record'); ?>>
    <a class="tls-record-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $tls_first = !isset($GLOBALS['tls_card_n']) && ($GLOBALS['tls_card_n'] = 1);
            the_post_thumbnail('tls-tray', $tls_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="tls-record-ph">' . tls_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="tls-record-bulk">
        <?php if ($tls_cat) : ?><a class="tls-record-section" href="<?php echo esc_url(get_category_link($tls_cat[0])); ?>"><?php echo esc_html($tls_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="tls-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
