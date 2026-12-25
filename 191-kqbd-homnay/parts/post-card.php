<?php
defined('ABSPATH') || exit;
$kzhn_cat = get_the_category();
?>
<article <?php post_class('kzhn-article'); ?>>
    <a class="kzhn-article-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kzhn_first = !isset($GLOBALS['kzhn_card_n']) && ($GLOBALS['kzhn_card_n'] = 1);
            the_post_thumbnail('kzhn-bay', $kzhn_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kzhn-article-ph">' . kzhn_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kzhn-article-content">
        <?php if ($kzhn_cat) : ?><a class="kzhn-article-classbox" href="<?php echo esc_url(get_category_link($kzhn_cat[0])); ?>"><?php echo esc_html($kzhn_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kzhn-article-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
