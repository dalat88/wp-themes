<?php
defined('ABSPATH') || exit;
$gom_cat = get_the_category();
?>
<article <?php post_class('gom-record'); ?>>
    <a class="gom-record-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $gom_first = !isset($GLOBALS['gom_card_n']) && ($GLOBALS['gom_card_n'] = 1);
            the_post_thumbnail('gom-module', $gom_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="gom-record-ph">' . gom_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="gom-record-middle">
        <?php if ($gom_cat) : ?><a class="gom-record-topic" href="<?php echo esc_url(get_category_link($gom_cat[0])); ?>"><?php echo esc_html($gom_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="gom-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
