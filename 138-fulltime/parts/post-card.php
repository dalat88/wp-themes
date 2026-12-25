<?php
defined('ABSPATH') || exit;
$ft_cat = get_the_category();
?>
<article <?php post_class('ft-article'); ?>>
    <a class="ft-article-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $ft_first = !isset($GLOBALS['ft_card_n']) && ($GLOBALS['ft_card_n'] = 1);
            the_post_thumbnail('ft-sheet', $ft_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="ft-article-ph">' . ft_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="ft-article-content">
        <?php if ($ft_cat) : ?><a class="ft-article-category" href="<?php echo esc_url(get_category_link($ft_cat[0])); ?>"><?php echo esc_html($ft_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="ft-article-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
