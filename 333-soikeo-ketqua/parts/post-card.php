<?php
defined('ABSPATH') || exit;
$skkq_cat = get_the_category();
?>
<article <?php post_class('skkq-article'); ?>>
    <a class="skkq-article-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $skkq_first = !isset($GLOBALS['skkq_card_n']) && ($GLOBALS['skkq_card_n'] = 1);
            the_post_thumbnail('skkq-slab', $skkq_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="skkq-article-ph">' . skkq_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="skkq-article-core">
        <?php if ($skkq_cat) : ?><a class="skkq-article-kind" href="<?php echo esc_url(get_category_link($skkq_cat[0])); ?>"><?php echo esc_html($skkq_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="skkq-article-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
