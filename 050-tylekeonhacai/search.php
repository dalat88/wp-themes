<?php
defined('ABSPATH') || exit;
$tln_q = trim(get_search_query(false));
$tln_type = tln_search_type();
get_header();
?>
<div class="tln-outer tln-lattice">
    <div class="tln-flow">
        <?php echo tln_page_top(
            array(array('Tìm kiếm')),
            $tln_q !== '' ? 'Kết quả tìm kiếm: ' . $tln_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="tln-scout tln-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="tln-s-page">Tìm kiếm</label>
            <input type="search" id="tln-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($tln_q); ?>">
            <?php if ($tln_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($tln_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo tln_icon('search'); ?></button>
        </form>
        <?php
        if ($tln_q !== '') {
            echo tln_search_body($tln_q, $tln_type);
        } else {
            echo '<section class="tln-tray">' . tln_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="tln-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
