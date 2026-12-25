<?php
defined('ABSPATH') || exit;
$kzho_cat = get_the_category();
?>
<article <?php post_class('kzho-writing'); ?>>
    <a class="kzho-writing-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kzho_first = !isset($GLOBALS['kzho_card_n']) && ($GLOBALS['kzho_card_n'] = 1);
            the_post_thumbnail('kzho-pane', $kzho_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kzho-writing-ph">' . kzho_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kzho-writing-middle">
        <?php if ($kzho_cat) : ?><a class="kzho-writing-section" href="<?php echo esc_url(get_category_link($kzho_cat[0])); ?>"><?php echo esc_html($kzho_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kzho-writing-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
