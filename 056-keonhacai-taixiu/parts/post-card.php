<?php
defined('ABSPATH') || exit;
$knou_cat = get_the_category();
?>
<article <?php post_class('knou-record'); ?>>
    <a class="knou-record-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $knou_first = !isset($GLOBALS['knou_card_n']) && ($GLOBALS['knou_card_n'] = 1);
            the_post_thumbnail('knou-tray', $knou_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="knou-record-ph">' . knou_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="knou-record-content">
        <?php if ($knou_cat) : ?><a class="knou-record-kind" href="<?php echo esc_url(get_category_link($knou_cat[0])); ?>"><?php echo esc_html($knou_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="knou-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
