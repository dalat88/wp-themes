<?php
defined('ABSPATH') || exit;
$kzca_cat = get_the_category();
?>
<article <?php post_class('kzca-writing'); ?>>
    <a class="kzca-writing-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kzca_first = !isset($GLOBALS['kzca_card_n']) && ($GLOBALS['kzca_card_n'] = 1);
            the_post_thumbnail('kzca-section', $kzca_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kzca-writing-ph">' . kzca_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kzca-writing-core">
        <?php if ($kzca_cat) : ?><a class="kzca-writing-category" href="<?php echo esc_url(get_category_link($kzca_cat[0])); ?>"><?php echo esc_html($kzca_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kzca-writing-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
