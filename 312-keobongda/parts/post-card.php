<?php
defined('ABSPATH') || exit;
$kbo_cat = get_the_category();
?>
<article <?php post_class('kbo-article'); ?>>
    <a class="kbo-article-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kbo_first = !isset($GLOBALS['kbo_card_n']) && ($GLOBALS['kbo_card_n'] = 1);
            the_post_thumbnail('kbo-module', $kbo_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kbo-article-ph">' . kbo_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kbo-article-core">
        <?php if ($kbo_cat) : ?><a class="kbo-article-kind" href="<?php echo esc_url(get_category_link($kbo_cat[0])); ?>"><?php echo esc_html($kbo_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kbo-article-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
