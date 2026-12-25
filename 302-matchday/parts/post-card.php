<?php
defined('ABSPATH') || exit;
$md_cat = get_the_category();
?>
<article <?php post_class('md-piece'); ?>>
    <a class="md-piece-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $md_first = !isset($GLOBALS['md_card_n']) && ($GLOBALS['md_card_n'] = 1);
            the_post_thumbnail('md-frame', $md_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="md-piece-ph">' . md_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="md-piece-middle">
        <?php if ($md_cat) : ?><a class="md-piece-section" href="<?php echo esc_url(get_category_link($md_cat[0])); ?>"><?php echo esc_html($md_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="md-piece-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
