<?php
defined('ABSPATH') || exit;
$kf_cat = get_the_category();
?>
<article <?php post_class('kf-post'); ?>>
    <a class="kf-post-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kf_first = !isset($GLOBALS['kf_card_n']) && ($GLOBALS['kf_card_n'] = 1);
            the_post_thumbnail('kf-container', $kf_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kf-post-ph">' . kf_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kf-post-bulk">
        <?php if ($kf_cat) : ?><a class="kf-post-genre" href="<?php echo esc_url(get_category_link($kf_cat[0])); ?>"><?php echo esc_html($kf_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kf-post-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
