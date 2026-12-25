<?php
defined('ABSPATH') || exit;
$gokq_cat = get_the_category();
?>
<article <?php post_class('gokq-record'); ?>>
    <a class="gokq-record-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $gokq_first = !isset($GLOBALS['gokq_card_n']) && ($GLOBALS['gokq_card_n'] = 1);
            the_post_thumbnail('gokq-bay', $gokq_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="gokq-record-ph">' . gokq_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="gokq-record-content">
        <?php if ($gokq_cat) : ?><a class="gokq-record-genre" href="<?php echo esc_url(get_category_link($gokq_cat[0])); ?>"><?php echo esc_html($gokq_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="gokq-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
