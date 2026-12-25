<?php
defined('ABSPATH') || exit;
$knkq_cat = get_the_category();
?>
<article <?php post_class('knkq-article'); ?>>
    <a class="knkq-article-thumbpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $knkq_first = !isset($GLOBALS['knkq_card_n']) && ($GLOBALS['knkq_card_n'] = 1);
            the_post_thumbnail('knkq-slab', $knkq_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="knkq-article-ph">' . knkq_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="knkq-article-bulk">
        <?php if ($knkq_cat) : ?><a class="knkq-article-category" href="<?php echo esc_url(get_category_link($knkq_cat[0])); ?>"><?php echo esc_html($knkq_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="knkq-article-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
