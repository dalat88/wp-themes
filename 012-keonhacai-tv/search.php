<?php
defined('ABSPATH') || exit;
$knt_q = trim(get_search_query(false));
$knt_type = knt_search_type();
get_header();
?>
<div class="knt-shellbox knt-layout">
    <div class="knt-flow">
        <?php echo knt_page_top(
            array(array('Tìm kiếm')),
            $knt_q !== '' ? 'Kết quả tìm kiếm: ' . $knt_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knt-scout knt-by-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knt-s-page">Tìm kiếm</label>
            <input type="search" id="knt-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knt_q); ?>">
            <?php if ($knt_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knt_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knt_icon('search'); ?></button>
        </form>
        <?php
        if ($knt_q !== '') {
            echo knt_search_body($knt_q, $knt_type);
        } else {
            echo '<section class="knt-bay">' . knt_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knt-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
