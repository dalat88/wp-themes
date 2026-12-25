<?php
defined('ABSPATH') || exit;
$skb_q = trim(get_search_query(false));
$skb_type = skb_search_type();
get_header();
?>
<div class="skb-casing skb-gridbox">
    <div class="skb-channel">
        <?php echo skb_page_top(
            array(array('Tìm kiếm')),
            $skb_q !== '' ? 'Kết quả tìm kiếm: ' . $skb_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="skb-scan skb-as-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="skb-s-page">Tìm kiếm</label>
            <input type="search" id="skb-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($skb_q); ?>">
            <?php if ($skb_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($skb_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo skb_icon('search'); ?></button>
        </form>
        <?php
        if ($skb_q !== '') {
            echo skb_search_body($skb_q, $skb_type);
        } else {
            echo '<section class="skb-slab">' . skb_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="skb-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
