<?php
defined('ABSPATH') || exit;
$knm_cat = get_the_category();
?>
<article <?php post_class('knm-record'); ?>>
    <a class="knm-record-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $knm_first = !isset($GLOBALS['knm_card_n']) && ($GLOBALS['knm_card_n'] = 1);
            the_post_thumbnail('knm-section', $knm_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="knm-record-ph">' . knm_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="knm-record-bulk">
        <?php if ($knm_cat) : ?><a class="knm-record-genre" href="<?php echo esc_url(get_category_link($knm_cat[0])); ?>"><?php echo esc_html($knm_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="knm-record-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
