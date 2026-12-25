<?php
defined('ABSPATH') || exit;
$kni_cat = get_the_category();
?>
<article <?php post_class('kni-record'); ?>>
    <a class="kni-record-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kni_first = !isset($GLOBALS['kni_card_n']) && ($GLOBALS['kni_card_n'] = 1);
            the_post_thumbnail('kni-pane', $kni_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kni-record-ph">' . kni_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kni-record-inner">
        <?php if ($kni_cat) : ?><a class="kni-record-genre" href="<?php echo esc_url(get_category_link($kni_cat[0])); ?>"><?php echo esc_html($kni_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kni-record-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
