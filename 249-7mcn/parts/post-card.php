<?php
defined('ABSPATH') || exit;
$mcn_cat = get_the_category();
?>
<article <?php post_class('mcn-record'); ?>>
    <a class="mcn-record-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $mcn_first = !isset($GLOBALS['mcn_card_n']) && ($GLOBALS['mcn_card_n'] = 1);
            the_post_thumbnail('mcn-frame', $mcn_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="mcn-record-ph">' . mcn_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="mcn-record-bulk">
        <?php if ($mcn_cat) : ?><a class="mcn-record-classbox" href="<?php echo esc_url(get_category_link($mcn_cat[0])); ?>"><?php echo esc_html($mcn_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="mcn-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
