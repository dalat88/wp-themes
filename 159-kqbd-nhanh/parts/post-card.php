<?php
defined('ABSPATH') || exit;
$kzna_cat = get_the_category();
?>
<article <?php post_class('kzna-writing'); ?>>
    <a class="kzna-writing-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kzna_first = !isset($GLOBALS['kzna_card_n']) && ($GLOBALS['kzna_card_n'] = 1);
            the_post_thumbnail('kzna-shelf', $kzna_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kzna-writing-ph">' . kzna_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kzna-writing-core">
        <?php if ($kzna_cat) : ?><a class="kzna-writing-genre" href="<?php echo esc_url(get_category_link($kzna_cat[0])); ?>"><?php echo esc_html($kzna_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kzna-writing-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
