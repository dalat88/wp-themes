<?php
defined('ABSPATH') || exit;
$tyl_cat = get_the_category();
?>
<article <?php post_class('tyl-record'); ?>>
    <a class="tyl-record-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $tyl_first = !isset($GLOBALS['tyl_card_n']) && ($GLOBALS['tyl_card_n'] = 1);
            the_post_thumbnail('tyl-frame', $tyl_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="tyl-record-ph">' . tyl_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="tyl-record-middle">
        <?php if ($tyl_cat) : ?><a class="tyl-record-category" href="<?php echo esc_url(get_category_link($tyl_cat[0])); ?>"><?php echo esc_html($tyl_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="tyl-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
