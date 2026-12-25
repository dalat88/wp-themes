<?php
defined('ABSPATH') || exit;
$bzde_cat = get_the_category();
?>
<article <?php post_class('bzde-article'); ?>>
    <a class="bzde-article-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bzde_first = !isset($GLOBALS['bzde_card_n']) && ($GLOBALS['bzde_card_n'] = 1);
            the_post_thumbnail('bzde-compartment', $bzde_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bzde-article-ph">' . bzde_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bzde-article-core">
        <?php if ($bzde_cat) : ?><a class="bzde-article-category" href="<?php echo esc_url(get_category_link($bzde_cat[0])); ?>"><?php echo esc_html($bzde_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bzde-article-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
