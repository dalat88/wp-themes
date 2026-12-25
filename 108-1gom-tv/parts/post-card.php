<?php
defined('ABSPATH') || exit;
$gotv_cat = get_the_category();
?>
<article <?php post_class('gotv-article'); ?>>
    <a class="gotv-article-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $gotv_first = !isset($GLOBALS['gotv_card_n']) && ($GLOBALS['gotv_card_n'] = 1);
            the_post_thumbnail('gotv-bay', $gotv_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="gotv-article-ph">' . gotv_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="gotv-article-inner">
        <?php if ($gotv_cat) : ?><a class="gotv-article-category" href="<?php echo esc_url(get_category_link($gotv_cat[0])); ?>"><?php echo esc_html($gotv_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="gotv-article-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
