<?php
defined('ABSPATH') || exit;
$bdhn_cat = get_the_category();
?>
<article <?php post_class('bdhn-writing'); ?>>
    <a class="bdhn-writing-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bdhn_first = !isset($GLOBALS['bdhn_card_n']) && ($GLOBALS['bdhn_card_n'] = 1);
            the_post_thumbnail('bdhn-sheet', $bdhn_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bdhn-writing-ph">' . bdhn_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bdhn-writing-core">
        <?php if ($bdhn_cat) : ?><a class="bdhn-writing-genre" href="<?php echo esc_url(get_category_link($bdhn_cat[0])); ?>"><?php echo esc_html($bdhn_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bdhn-writing-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
