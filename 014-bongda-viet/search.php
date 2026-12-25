<?php
defined('ABSPATH') || exit;
$bdvn_q = trim(get_search_query(false));
$bdvn_type = bdvn_search_type();
get_header();
?>
<div class="bdvn-shellbox bdvn-lattice">
    <div class="bdvn-newsline">
        <?php echo bdvn_page_top(
            array(array('Tìm kiếm')),
            $bdvn_q !== '' ? 'Kết quả tìm kiếm: ' . $bdvn_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bdvn-scan bdvn-has-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bdvn-s-page">Tìm kiếm</label>
            <input type="search" id="bdvn-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bdvn_q); ?>">
            <?php if ($bdvn_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bdvn_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bdvn_icon('search'); ?></button>
        </form>
        <?php
        if ($bdvn_q !== '') {
            echo bdvn_search_body($bdvn_q, $bdvn_type);
        } else {
            echo '<section class="bdvn-slab">' . bdvn_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bdvn-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
