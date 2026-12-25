<?php
defined('ABSPATH') || exit;

$ids = array_slice(array_values(array_diff(S240_SITE['top_leagues'], array(2, 3))), 0, 4);
S240_Feed::many(array_map(fn ($id) => "football/standings/$id.json", $ids));
S240_Feed::many(array_map(fn ($id) => "football/leagues/$id/" . s240_fb_season((int) $id) . '.json', $ids));
$leagues = array();
foreach ($ids as $id) {
    $season = s240_fb_league((int) $id);
    $n = s240_fb_totals(s240_fb_counted($season['items']));
    if ($n['done'] > 9) {
        $leagues[] = $n + array('name' => $season['league']['name'], 'mean' => $n['goals'] / $n['done']);
    }
}
usort($leagues, fn ($a, $b) => $b['mean'] <=> $a['mean']);
$main = s240_fb_teams((int) $ids[0]);
$name = $main['league']['name'];
$rates = s240_rates($main['items']);
$shift = s240_shift($rates);
$next = array_slice(array_values(array_filter(s240_fb_league((int) $ids[0])['items'], fn ($e) => $e['state'] === 'ns' && $e['ts'] > time())), 0, 6);
$done = array_sum(array_column($leagues, 'done'));
$goals = array_sum(array_column($leagues, 'goals'));
?>
<article class="s240-study">
    <header class="s240-study-head">
        <h1>Phân tích bóng đá: ai ghi nhiều, ai thủng ít, ai đang đổi khác</h1>
        <?php if ($leagues && $rates) : ?>
            <div class="s240-abstract">
                <h2>Tóm tắt</h2>
                <p>Báo cáo đọc <?php echo s240_number($done); ?> trận đã chốt kết quả của <?php echo count($leagues); ?> giải. Trung bình mỗi trận có <?php echo s240_number($goals / $done, 2); ?> bàn. <?php echo esc_html($leagues[0]['name']); ?> nhiều bàn nhất, <?php echo esc_html(end($leagues)['name']); ?> ít bàn nhất. Phần sau đi sâu vào <?php echo count($rates); ?> đội <?php echo esc_html($name); ?>.</p>
            </div>
            <nav class="s240-study-toc" aria-label="Mục trong báo cáo">
                <a href="#giai"><span>A</span> Giải nào nhiều bàn nhất</a>
                <a href="#doi"><span>B</span> Đội nào mạnh hai đầu sân</a>
                <a href="#doi-khac"><span>C</span> Đội nào đang đổi khác</a>
                <a href="#tran-toi"><span>D</span> Các trận để kiểm chứng</a>
            </nav>
        <?php endif; ?>
    </header>
    <?php if ($leagues && $rates) : ?>
        <section id="giai">
            <h2><span>A</span> Giải nào nhiều bàn nhất</h2>
            <figure>
                <?php echo s240_plot_leagues($leagues); ?>
                <figcaption><b>Hình 1.</b> Số bàn trung bình mỗi trận ở từng giải, mùa hiện tại.</figcaption>
            </figure>
            <aside>
                <p>Chênh lệch giữa hai đầu là <?php echo s240_number($leagues[0]['mean'] - end($leagues)['mean'], 2); ?> bàn mỗi trận, tức khoảng <?php echo round(10 * ($leagues[0]['mean'] - end($leagues)['mean'])); ?> bàn sau mười trận.</p>
            </aside>
            <figure>
                <figcaption><b>Bảng 1.</b> Kết quả chia theo sân và hai mốc bàn thắng.</figcaption>
                <?php echo s240_table_leagues($leagues); ?>
            </figure>
            <aside>
                <p>Trên 2,5 nghĩa là trận có từ ba bàn. Trận bị xử thua và loạt play-off không được tính.</p>
            </aside>
        </section>
        <section id="doi">
            <h2><span>B</span> Đội nào mạnh hai đầu sân</h2>
            <figure>
                <?php echo s240_plot_teams($rates); ?>
                <figcaption><b>Hình 2.</b> <?php echo count($rates); ?> đội <?php echo esc_html($name); ?> theo số bàn ghi và thủng mỗi trận. Hai đường mảnh là mức trung bình của giải.</figcaption>
            </figure>
            <aside>
                <p>Càng sang phải càng ghi nhiều. Càng lên cao càng thủng ít. Chấm xanh hơn mức trung bình ở cả hai mặt, chấm cam kém ở cả hai, chấm xám được một mặt.</p>
                <p><?php echo esc_html(s240_corner($rates)); ?></p>
                <p><a href="<?php echo esc_url(s240_url('stats')); ?>">Số liệu đầy đủ của từng đội</a></p>
            </aside>
        </section>
        <section id="doi-khac">
            <h2><span>C</span> Đội nào đang đổi khác</h2>
            <figure>
                <?php echo s240_plot_shift($shift); ?>
                <figcaption><b>Hình 3.</b> Điểm mỗi trận trong sáu trận gần nhất (chấm đặc) so với cả mùa (chấm rỗng).</figcaption>
            </figure>
            <aside>
                <p><?php echo esc_html($shift[0]['team']['name']); ?> tăng mạnh nhất: <?php echo s240_number($shift[0]['late'], 2); ?> điểm mỗi trận gần đây, cả mùa là <?php echo s240_number($shift[0]['ppg'], 2); ?>.</p>
                <p>Sáu trận là mẫu nhỏ. Lịch đấu dễ hay khó cũng làm chấm đặc chạy xa.</p>
            </aside>
        </section>
        <?php if ($next) : ?>
            <section id="tran-toi">
                <h2><span>D</span> Các trận để kiểm chứng</h2>
                <figure>
                    <figcaption><b>Bảng 2.</b> Trận <?php echo esc_html($name); ?> sắp tới, kèm bàn ghi và bàn thủng mỗi trận của hai đội.</figcaption>
                    <?php echo s240_table_next($next, $rates); ?>
                </figure>
                <aside>
                    <p>Đọc cùng Hình 2: đội nằm góc trên bên phải gặp đội góc dưới bên trái là cặp chênh lệch nhất.</p>
                    <p><a href="<?php echo esc_url(s240_url('tips')); ?>">Phân tích riêng từng trận lớn</a></p>
                </aside>
            </section>
        <?php endif; ?>
    <?php else : ?>
        <?php echo s240_none($main, 'Chưa đủ trận đã chốt để viết báo cáo.'); ?>
    <?php endif; ?>
    <?php echo s240_posts_zone('Bài phân tích', 4); ?>
</article>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s240-prose s240-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
