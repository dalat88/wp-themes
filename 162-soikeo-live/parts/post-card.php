<?php
defined('ABSPATH') || exit;
$sklv_cat = get_the_category();
?>
<article <?php post_class('sklv-piece'); ?>>
    <a class="sklv-piece-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $sklv_first = !isset($GLOBALS['sklv_card_n']) && ($GLOBALS['sklv_card_n'] = 1);
            the_post_thumbnail('sklv-block', $sklv_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="sklv-piece-ph">' . sklv_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="sklv-piece-middle">
        <?php if ($sklv_cat) : ?><a class="sklv-piece-genre" href="<?php echo esc_url(get_category_link($sklv_cat[0])); ?>"><?php echo esc_html($sklv_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="sklv-piece-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
