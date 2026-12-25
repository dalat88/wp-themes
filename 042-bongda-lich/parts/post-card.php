<?php
defined('ABSPATH') || exit;
$bdli_cat = get_the_category();
?>
<article <?php post_class('bdli-essay'); ?>>
    <a class="bdli-essay-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bdli_first = !isset($GLOBALS['bdli_card_n']) && ($GLOBALS['bdli_card_n'] = 1);
            the_post_thumbnail('bdli-sheet', $bdli_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bdli-essay-ph">' . bdli_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bdli-essay-content">
        <?php if ($bdli_cat) : ?><a class="bdli-essay-category" href="<?php echo esc_url(get_category_link($bdli_cat[0])); ?>"><?php echo esc_html($bdli_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bdli-essay-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
