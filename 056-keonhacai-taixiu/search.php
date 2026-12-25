<?php
defined('ABSPATH') || exit;
$knou_q = trim(get_search_query(false));
$knou_type = knou_search_type();
get_header();
?>
<div class="knou-container knou-mesh">
    <div class="knou-roll">
        <?php echo knou_page_top(
            array(array('Tìm kiếm')),
            $knou_q !== '' ? 'Kết quả tìm kiếm: ' . $knou_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knou-scout knou-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knou-s-page">Tìm kiếm</label>
            <input type="search" id="knou-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knou_q); ?>">
            <?php if ($knou_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knou_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knou_icon('search'); ?></button>
        </form>
        <?php
        if ($knou_q !== '') {
            echo knou_search_body($knou_q, $knou_type);
        } else {
            echo '<section class="knou-tray">' . knou_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knou-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
