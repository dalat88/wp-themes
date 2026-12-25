<?php
defined('ABSPATH') || exit;
$bzsa_cat = get_the_category();
?>
<article <?php post_class('bzsa-record'); ?>>
    <a class="bzsa-record-thumbpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bzsa_first = !isset($GLOBALS['bzsa_card_n']) && ($GLOBALS['bzsa_card_n'] = 1);
            the_post_thumbnail('bzsa-block', $bzsa_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bzsa-record-ph">' . bzsa_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bzsa-record-inner">
        <?php if ($bzsa_cat) : ?><a class="bzsa-record-category" href="<?php echo esc_url(get_category_link($bzsa_cat[0])); ?>"><?php echo esc_html($bzsa_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bzsa-record-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
