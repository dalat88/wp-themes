<?php
defined('ABSPATH') || exit;
$utli_cat = get_the_category();
?>
<article <?php post_class('utli-writing'); ?>>
    <a class="utli-writing-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $utli_first = !isset($GLOBALS['utli_card_n']) && ($GLOBALS['utli_card_n'] = 1);
            the_post_thumbnail('utli-slab', $utli_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="utli-writing-ph">' . utli_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="utli-writing-core">
        <?php if ($utli_cat) : ?><a class="utli-writing-section" href="<?php echo esc_url(get_category_link($utli_cat[0])); ?>"><?php echo esc_html($utli_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="utli-writing-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
