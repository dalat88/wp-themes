<?php
defined('ABSPATH') || exit;
$knkq_q = trim(get_search_query(false));
$knkq_type = knkq_search_type();
get_header();
?>
<div class="knkq-envelope knkq-lattice">
    <div class="knkq-flow">
        <?php echo knkq_page_top(
            array(array('Tìm kiếm')),
            $knkq_q !== '' ? 'Kết quả tìm kiếm: ' . $knkq_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knkq-searcher knkq-by-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knkq-s-page">Tìm kiếm</label>
            <input type="search" id="knkq-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knkq_q); ?>">
            <?php if ($knkq_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knkq_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knkq_icon('search'); ?></button>
        </form>
        <?php
        if ($knkq_q !== '') {
            echo knkq_search_body($knkq_q, $knkq_type);
        } else {
            echo '<section class="knkq-slab">' . knkq_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knkq-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
