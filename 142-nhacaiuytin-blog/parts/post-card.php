<?php
defined('ABSPATH') || exit;
$ncb_cat = get_the_category();
?>
<article <?php post_class('ncb-article'); ?>>
    <a class="ncb-article-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $ncb_first = !isset($GLOBALS['ncb_card_n']) && ($GLOBALS['ncb_card_n'] = 1);
            the_post_thumbnail('ncb-unit', $ncb_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="ncb-article-ph">' . ncb_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="ncb-article-content">
        <?php if ($ncb_cat) : ?><a class="ncb-article-category" href="<?php echo esc_url(get_category_link($ncb_cat[0])); ?>"><?php echo esc_html($ncb_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="ncb-article-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
