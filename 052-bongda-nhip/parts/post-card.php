<?php
defined('ABSPATH') || exit;
$bznh_cat = get_the_category();
?>
<article <?php post_class('bznh-writing'); ?>>
    <a class="bznh-writing-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bznh_first = !isset($GLOBALS['bznh_card_n']) && ($GLOBALS['bznh_card_n'] = 1);
            the_post_thumbnail('bznh-section', $bznh_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bznh-writing-ph">' . bznh_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bznh-writing-content">
        <?php if ($bznh_cat) : ?><a class="bznh-writing-genre" href="<?php echo esc_url(get_category_link($bznh_cat[0])); ?>"><?php echo esc_html($bznh_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bznh-writing-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
