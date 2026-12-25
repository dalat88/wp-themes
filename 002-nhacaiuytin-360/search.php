<?php
defined('ABSPATH') || exit;
$utts_q = trim(get_search_query(false));
$utts_type = utts_search_type();
get_header();
?>
<div class="utts-envelope utts-layout">
    <div class="utts-channel">
        <?php echo utts_page_top(
            array(array('Tìm kiếm')),
            $utts_q !== '' ? 'Kết quả tìm kiếm: ' . $utts_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="utts-scout utts-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="utts-s-page">Tìm kiếm</label>
            <input type="search" id="utts-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($utts_q); ?>">
            <?php if ($utts_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($utts_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo utts_icon('search'); ?></button>
        </form>
        <?php
        if ($utts_q !== '') {
            echo utts_search_body($utts_q, $utts_type);
        } else {
            echo '<section class="utts-slab">' . utts_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="utts-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
