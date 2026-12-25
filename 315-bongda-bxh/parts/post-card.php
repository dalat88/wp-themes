<?php
defined('ABSPATH') || exit;
$bdbh_cat = get_the_category();
?>
<article <?php post_class('bdbh-essay'); ?>>
    <a class="bdbh-essay-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bdbh_first = !isset($GLOBALS['bdbh_card_n']) && ($GLOBALS['bdbh_card_n'] = 1);
            the_post_thumbnail('bdbh-section', $bdbh_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bdbh-essay-ph">' . bdbh_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bdbh-essay-core">
        <?php if ($bdbh_cat) : ?><a class="bdbh-essay-category" href="<?php echo esc_url(get_category_link($bdbh_cat[0])); ?>"><?php echo esc_html($bdbh_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bdbh-essay-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
