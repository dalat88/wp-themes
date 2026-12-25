<?php
defined('ABSPATH') || exit;
$kna_cat = get_the_category();
?>
<article <?php post_class('kna-piece'); ?>>
    <a class="kna-piece-thumbpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kna_first = !isset($GLOBALS['kna_card_n']) && ($GLOBALS['kna_card_n'] = 1);
            the_post_thumbnail('kna-sheet', $kna_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kna-piece-ph">' . kna_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kna-piece-bulk">
        <?php if ($kna_cat) : ?><a class="kna-piece-category" href="<?php echo esc_url(get_category_link($kna_cat[0])); ?>"><?php echo esc_html($kna_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kna-piece-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
