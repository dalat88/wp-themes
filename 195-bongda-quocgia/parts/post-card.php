<?php
defined('ABSPATH') || exit;
$bzqg_cat = get_the_category();
?>
<article <?php post_class('bzqg-piece'); ?>>
    <a class="bzqg-piece-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bzqg_first = !isset($GLOBALS['bzqg_card_n']) && ($GLOBALS['bzqg_card_n'] = 1);
            the_post_thumbnail('bzqg-section', $bzqg_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bzqg-piece-ph">' . bzqg_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bzqg-piece-bulk">
        <?php if ($bzqg_cat) : ?><a class="bzqg-piece-genre" href="<?php echo esc_url(get_category_link($bzqg_cat[0])); ?>"><?php echo esc_html($bzqg_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bzqg-piece-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
