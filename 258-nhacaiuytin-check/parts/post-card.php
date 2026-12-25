<?php
defined('ABSPATH') || exit;
$ncc_cat = get_the_category();
?>
<article <?php post_class('ncc-record'); ?>>
    <a class="ncc-record-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $ncc_first = !isset($GLOBALS['ncc_card_n']) && ($GLOBALS['ncc_card_n'] = 1);
            the_post_thumbnail('ncc-block', $ncc_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="ncc-record-ph">' . ncc_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="ncc-record-content">
        <?php if ($ncc_cat) : ?><a class="ncc-record-kind" href="<?php echo esc_url(get_category_link($ncc_cat[0])); ?>"><?php echo esc_html($ncc_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="ncc-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
