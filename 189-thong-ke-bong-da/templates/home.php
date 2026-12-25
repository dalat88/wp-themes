<?php
defined('ABSPATH') || exit;

$books = array();
$done = 0;
foreach (S125_SITE['top_leagues'] as $id) {
    $season = s125_fb_league((int) $id);
    $n = s125_fb_totals(s125_fb_counted($season['items']));
    if ($n['done'] > 9) {
        $books[(int) $id] = array('league' => $season['league'], 'n' => $n, 'rate' => $n['goals'] / $n['done']);
        $done += $n['done'];
    }
}
uasort($books, fn ($a, $b) => $b['rate'] <=> $a['rate']);
$main = (int) S125_SITE['top_leagues'][0];
$book = $books[$main] ?? reset($books);
$main = $book ? (int) $book['league']['id'] : $main;
$teams = array_filter(s125_fb_teams($main)['items'], fn ($t) => $t['pl'] > 4);
$day = s125_fb_day(s125_day());
$lines = s125_note_matches($day['items'], 8);
$posts = s125_posts(8);
?>
<div class="s125-sheet">
    <section class="s125-piece s125-piece-first">
        <div class="s125-aside">
            <?php if ($books) : ?>
                <p>Đếm từ <b><?php echo esc_html(s125_number($done)); ?></b> trận đã chốt tỷ số ở <?php echo count($books); ?> giải.</p>
                <p>Giải nhiều bàn nhất hơn giải ít bàn nhất <b><?php echo esc_html(s125_number(reset($books)['rate'] - end($books)['rate'], 2)); ?></b> bàn mỗi trận. Khoảng cách này nhỏ hơn người ta hay nghĩ.</p>
            <?php endif; ?>
        </div>
        <div class="s125-piece-body">
            <h1>Thống kê bóng đá, ghi từng trận một</h1>
            <h2>Bàn thắng mỗi trận ở từng giải</h2>
            <?php if ($books) : ?>
                <ol class="s125-bars">
                    <?php foreach ($books as $id => $b) : ?>
                        <?php echo s125_pen_bar($b['league']['name'], $b['rate'], reset($books)['rate'], s125_url('stats', array($id, $b['league']['name']))); ?>
                    <?php endforeach; ?>
                </ol>
            <?php else : ?>
                <?php echo s125_gap('Trang này còn trống', 'Nguồn chưa trả kết quả của các giải lớn nên chưa có gì để đếm.'); ?>
            <?php endif; ?>
        </div>
    </section>
    <?php if ($book) : ?>
        <section class="s125-piece">
            <div class="s125-aside">
                <p>Mỗi vạch là một trận. Năm vạch gạch thành một bó.</p>
                <p>Ba tỷ số đầu chiếm <b><?php echo round(100 * array_sum(array_slice($book['n']['scores'], 0, 3)) / $book['n']['done']); ?>%</b> số trận.</p>
            </div>
            <div class="s125-piece-body">
                <h2>Tỷ số hay gặp ở <?php echo esc_html($book['league']['name']); ?></h2>
                <dl class="s125-tallies">
                    <?php foreach (array_slice($book['n']['scores'], 0, 8, true) as $score => $k) : ?>
                        <div><dt><?php echo esc_html((string) $score); ?></dt><dd><?php echo s125_tally((int) $k); ?><span><?php echo (int) $k; ?> trận</span></dd></div>
                    <?php endforeach; ?>
                </dl>
            </div>
        </section>
    <?php endif; ?>
    <?php if (count($teams) > 7) : ?>
        <section class="s125-piece">
            <div class="s125-aside">
                <p>Càng sang phải càng ghi nhiều. Càng lên cao càng ít thủng lưới.</p>
                <p>Đội nằm trên đường đứt nét ghi nhiều hơn số bàn phải nhận.</p>
                <?php echo s125_quick_facts($teams); ?>
            </div>
            <div class="s125-piece-body">
                <h2>Ghi và thủng, <?php echo count($teams); ?> đội trên một mặt giấy</h2>
                <?php echo s125_scatter($teams); ?>
                <p><a class="s125-pen-link" href="<?php echo esc_url(s125_url('stats', array($main, $book['league']['name']))); ?>">Mở bảng số của từng đội</a></p>
            </div>
        </section>
    <?php endif; ?>
    <section class="s125-piece">
        <div class="s125-aside">
            <p>Hôm nay nguồn có <b><?php echo count($day['items']); ?></b> trận. Ở đây chỉ chép tám trận đáng chú ý.</p>
            <p>Tỷ số khoanh tròn là trận đã xong.</p>
        </div>
        <div class="s125-piece-body">
            <h2>Trận trong ngày</h2>
            <?php echo $lines ? s125_live('day', '<div class="s125-wires">' . implode('', array_map('s125_ui_event', $lines)) . '</div>') : s125_none($day, 'Hôm nay không có trận nào để chép.'); ?>
            <p><a class="s125-pen-link" href="<?php echo esc_url(s125_url('fixtures')); ?>">Chép đủ lịch hôm nay</a></p>
        </div>
    </section>
    <?php if ($posts) : ?>
        <section class="s125-piece">
            <div class="s125-aside">
                <p>Nên đọc mục cỡ mẫu trước khi tin vào bất kỳ phần trăm nào.</p>
            </div>
            <div class="s125-piece-body">
                <h2>Mục lục bài viết</h2>
                <?php echo implode('', array_map('s125_ui_post', $posts)); ?>
                <p><a class="s125-pen-link" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Lật sang mục lục đầy đủ</a></p>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s125-prose s125-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
