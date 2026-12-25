<?php
defined('ABSPATH') || exit;
$bzcl_cat = get_the_category();
?>
<article <?php post_class('bzcl-record'); ?>>
    <a class="bzcl-record-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bzcl_first = !isset($GLOBALS['bzcl_card_n']) && ($GLOBALS['bzcl_card_n'] = 1);
            the_post_thumbnail('bzcl-shelf', $bzcl_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bzcl-record-ph">' . bzcl_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bzcl-record-middle">
        <?php if ($bzcl_cat) : ?><a class="bzcl-record-classbox" href="<?php echo esc_url(get_category_link($bzcl_cat[0])); ?>"><?php echo esc_html($bzcl_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bzcl-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
