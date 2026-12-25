<?php
defined('ABSPATH') || exit;

$day = s194_fb_day(s194_day());
$book = s194_today_book($day['items'], 56);
$open = count(s194_event_groups($day['items']));
$top = s194_top_leagues();
$all = s194_fb_leagues();
$hot = s194_fb_hot(40);
$next = array_slice(s194_event_pick($hot['items'], 'ns'), 0, 12);
?>
<div class="s194-holder s194-front" data-board data-whole>
    <div class="s194-front-ask">
        <h1>Dữ liệu giải đấu, tra theo vần</h1>
        <div class="s194-strainer s194-ask">
            <label class="s194-strainer-find"><?php echo s194_icon('search', 24); ?><span class="s194-sr">Tìm giải hoặc quốc gia có trận hôm nay</span><input type="search" data-find-input placeholder="Giải hoặc nước có trận hôm nay" autocomplete="off"></label>
        </div>
        <p>Sổ đầy đủ ghi <a href="<?php echo esc_url(s194_url('leagues')); ?>"><?php echo esc_html(s194_number(count($all['items']))); ?> giải</a>. Trang này in <?php echo $open > 56 ? '56 trên ' . $open : $open; ?> giải có bóng lăn <?php echo esc_html(mb_strtolower(s194_weekday(s194_day())) . ' ' . s194_time('d/m')); ?>.</p>
    </div>
    <?php echo s194_dial($book); ?>
    <div class="s194-front-page">
        <?php echo $book ? s194_book($book) . '<p class="s194-scoreboard-none" data-none hidden>Hôm nay không có giải nào khớp. Thử ở sổ đầy đủ.</p>' : s194_none($day, 'Hôm nay nguồn không có giải nào thi đấu.'); ?>
        <aside class="s194-boxes" aria-label="Các giải lớn">
            <?php echo implode('', array_map('s194_display_ad', array_slice($top, 0, 4, true))); ?>
        </aside>
    </div>
</div>
<section class="s194-white">
    <div class="s194-holder">
        <header>
            <h2>Trang trắng: ai đang dẫn đầu</h2>
            <a href="<?php echo esc_url(s194_url('scorers')); ?>">Danh sách ghi bàn đầy đủ</a>
        </header>
        <div class="s194-white-cols"><?php echo implode('', array_map('s194_white_page', array(39, 140, 135, 78))); ?></div>
    </div>
</section>
<div class="s194-holder s194-hours">
    <header>
        <h2>Giờ hẹn gần nhất</h2>
        <a href="<?php echo esc_url(s194_url('stats')); ?>">Số liệu từng giải</a>
    </header>
    <?php echo $next ? '<div class="s194-hours-list">' . implode('', array_map('s194_ui_event', $next)) . '</div>' : s194_none($hot, 'Chưa có trận nào sắp đá trong danh sách nguồn chú ý.'); ?>
</div>
<?php if (s194_posts(1)) : ?>
    <section class="s194-holder s194-small">
        <header>
            <h2>Mục rao bài</h2>
            <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Xem cả mục</a>
        </header>
        <?php echo s194_classifieds(s194_post_cats()); ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s194-prose s194-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
