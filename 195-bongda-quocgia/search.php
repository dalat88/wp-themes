<?php
defined('ABSPATH') || exit;
$bzqg_q = trim(get_search_query(false));
$bzqg_type = bzqg_search_type();
get_header();
?>
<div class="bzqg-casing bzqg-lattice">
    <div class="bzqg-listfeed">
        <?php echo bzqg_page_top(
            array(array('Tìm kiếm')),
            $bzqg_q !== '' ? 'Kết quả tìm kiếm: ' . $bzqg_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bzqg-scan bzqg-has-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bzqg-s-page">Tìm kiếm</label>
            <input type="search" id="bzqg-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bzqg_q); ?>">
            <?php if ($bzqg_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bzqg_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bzqg_icon('search'); ?></button>
        </form>
        <?php
        if ($bzqg_q !== '') {
            echo bzqg_search_body($bzqg_q, $bzqg_type);
        } else {
            echo '<section class="bzqg-section">' . bzqg_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bzqg-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
