<?php
defined('ABSPATH') || exit;
$blu_cat = get_the_category();
?>
<article <?php post_class('blu-record'); ?>>
    <a class="blu-record-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $blu_first = !isset($GLOBALS['blu_card_n']) && ($GLOBALS['blu_card_n'] = 1);
            the_post_thumbnail('blu-module', $blu_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="blu-record-ph">' . blu_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="blu-record-inner">
        <?php if ($blu_cat) : ?><a class="blu-record-genre" href="<?php echo esc_url(get_category_link($blu_cat[0])); ?>"><?php echo esc_html($blu_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="blu-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
