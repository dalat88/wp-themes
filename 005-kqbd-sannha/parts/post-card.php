<?php
defined('ABSPATH') || exit;
$kzcn_cat = get_the_category();
?>
<article <?php post_class('kzcn-article'); ?>>
    <a class="kzcn-article-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kzcn_first = !isset($GLOBALS['kzcn_card_n']) && ($GLOBALS['kzcn_card_n'] = 1);
            the_post_thumbnail('kzcn-compartment', $kzcn_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kzcn-article-ph">' . kzcn_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kzcn-article-inner">
        <?php if ($kzcn_cat) : ?><a class="kzcn-article-topic" href="<?php echo esc_url(get_category_link($kzcn_cat[0])); ?>"><?php echo esc_html($kzcn_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kzcn-article-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
