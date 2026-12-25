<?php
defined('ABSPATH') || exit;
$nct_cat = get_the_category();
?>
<article <?php post_class('nct-writing'); ?>>
    <a class="nct-writing-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $nct_first = !isset($GLOBALS['nct_card_n']) && ($GLOBALS['nct_card_n'] = 1);
            the_post_thumbnail('nct-module', $nct_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="nct-writing-ph">' . nct_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="nct-writing-content">
        <?php if ($nct_cat) : ?><a class="nct-writing-topic" href="<?php echo esc_url(get_category_link($nct_cat[0])); ?>"><?php echo esc_html($nct_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="nct-writing-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
