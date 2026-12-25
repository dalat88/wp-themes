<?php
defined('ABSPATH') || exit;
$tnu_cat = get_the_category();
?>
<article <?php post_class('tnu-article'); ?>>
    <a class="tnu-article-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $tnu_first = !isset($GLOBALS['tnu_card_n']) && ($GLOBALS['tnu_card_n'] = 1);
            the_post_thumbnail('tnu-shelf', $tnu_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="tnu-article-ph">' . tnu_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="tnu-article-core">
        <?php if ($tnu_cat) : ?><a class="tnu-article-topic" href="<?php echo esc_url(get_category_link($tnu_cat[0])); ?>"><?php echo esc_html($tnu_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="tnu-article-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
