<?php
defined('ABSPATH') || exit;
$bdkq_cat = get_the_category();
?>
<article <?php post_class('bdkq-record'); ?>>
    <a class="bdkq-record-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bdkq_first = !isset($GLOBALS['bdkq_card_n']) && ($GLOBALS['bdkq_card_n'] = 1);
            the_post_thumbnail('bdkq-shelf', $bdkq_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bdkq-record-ph">' . bdkq_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bdkq-record-bulk">
        <?php if ($bdkq_cat) : ?><a class="bdkq-record-topic" href="<?php echo esc_url(get_category_link($bdkq_cat[0])); ?>"><?php echo esc_html($bdkq_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bdkq-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>
