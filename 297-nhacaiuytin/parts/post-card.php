<?php
defined('ABSPATH') || exit;
$ncu_cat = get_the_category();
?>
<article <?php post_class('ncu-record'); ?>>
    <a class="ncu-record-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $ncu_first = !isset($GLOBALS['ncu_card_n']) && ($GLOBALS['ncu_card_n'] = 1);
            the_post_thumbnail('ncu-block', $ncu_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="ncu-record-ph">' . ncu_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="ncu-record-content">
        <?php if ($ncu_cat) : ?><a class="ncu-record-genre" href="<?php echo esc_url(get_category_link($ncu_cat[0])); ?>"><?php echo esc_html($ncu_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="ncu-record-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
