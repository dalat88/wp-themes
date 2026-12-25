<?php
defined('ABSPATH') || exit;
$bds_cat = get_the_category();
?>
<article <?php post_class('bds-article'); ?>>
    <a class="bds-article-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bds_first = !isset($GLOBALS['bds_card_n']) && ($GLOBALS['bds_card_n'] = 1);
            the_post_thumbnail('bds-pane', $bds_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bds-article-ph">' . bds_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bds-article-core">
        <?php if ($bds_cat) : ?><a class="bds-article-kind" href="<?php echo esc_url(get_category_link($bds_cat[0])); ?>"><?php echo esc_html($bds_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bds-article-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
