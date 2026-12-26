<?php
defined('ABSPATH') || exit;

$s = s159_lot_stats('mb', 30);
$t = s159_trials();
$base = 100 * (1 - 0.99 ** 27);
$spread = $t['tested'] ? 200 * sqrt(($base / 100) * (1 - $base / 100) / $t['tested']) : 0;
$claims = array(
    'roi' => array('Đề hôm nay rơi lại thành lô ngày mai', 'Lấy hai số cuối giải đặc biệt rồi tìm trong 27 giải của kỳ sau.'),
    'gan' => array('Số vắng lâu rồi thì cũng phải về', 'Trước mỗi kỳ, chọn cặp đang vắng lâu nhất.'),
    'bong' => array('Cứ lấy bóng của đề mà nuôi', 'Đổi từng chữ số sang bóng: 0 với 5, 1 với 6, 2 với 7, 3 với 8, 4 với 9.'),
    'nong' => array('Số đang nóng thì còn nóng tiếp', 'Trước mỗi kỳ, chọn cặp về nhiều nhất trong 30 kỳ liền trước.'),
    'lon' => array('Đề lộn kiểu gì cũng có mặt', 'Đảo hai số cuối giải đặc biệt rồi dò ở kỳ sau.'),
    'ghep' => array('Ghép đầu giải đặc biệt với đuôi giải nhất', 'Chữ số đầu của giải đặc biệt đứng trước, chữ số cuối của giải nhất đứng sau.'),
);
$line = implode("\n", array_map(fn ($d) => $d['day'] . ':' . implode('', $d['tails']), $t['draws']));
$mine = count(array_filter($t['draws'], fn ($d) => in_array('68', $d['tails'], true)));
$posts = (string) get_permalink((int) get_option('page_for_posts'));
?>
<section class="s159-doubt">
    <div class="s159-doubt-in">
        <div class="s159-doubt-say">
            <h1>Soi cầu xổ số có đúng không?</h1>
            <p>Chúng tôi đem sáu mẹo quen tai chạy lại trên <?php echo (int) $t['tested']; ?> kỳ miền Bắc đã quay, rồi so với một người nhắm mắt chọn bừa.</p>
            <a class="s159-forward" href="#ho-so">Xem sáu phép thử</a>
            <p class="s159-doubt-tip">Di kính trên bảng số để thấy mỗi cặp đã về mấy lần trong <?php echo (int) $s['draws']; ?> kỳ.</p>
        </div>
        <?php echo $s['draws'] ? s159_lens_field($s['count']) : s159_none($s, 'Chưa có số liệu để đặt dưới kính.'); ?>
    </div>
</section>
<?php if ($t['tested']) : ?>
    <section class="s159-cases" id="ho-so">
        <header>
            <h2>Sáu mẹo lên bàn soi</h2>
            <p>Một cặp số bất kỳ có mặt trong 27 giải miền Bắc với xác suất <?php echo esc_html(number_format($base, 1, ',', '')); ?>%. Dải màu chanh là khoảng dao động bình thường khi chọn bừa. Mẹo nào rơi trong dải thì chưa hơn gì may rủi.</p>
        </header>
        <ol>
            <?php foreach ($claims as $key => [$say, $how]) : ?>
                <?php
                $rate = 100 * $t['hits'][$key] / $t['tested'];
                $mark = abs($rate - $base) <= $spread ? 'same' : ($rate > $base ? 'over' : 'under');
                ?>
                <li>
                    <div class="s159-claim"><p><?php echo esc_html($say); ?></p></div>
                    <div class="s159-test">
                        <p><?php echo esc_html($how); ?></p>
                        <?php echo s159_gauge($rate, $base, $spread); ?>
                    </div>
                    <p class="s159-seal s159-seal-<?php echo esc_attr($mark); ?>"><small>Đã kiểm chứng</small><b><?php echo esc_html(array('same' => 'Như chọn bừa', 'over' => 'Nhỉnh hơn, cần thử tiếp', 'under' => 'Kém cả chọn bừa')[$mark]); ?></b><span>Trúng <?php echo (int) $t['hits'][$key]; ?>/<?php echo (int) $t['tested']; ?> kỳ</span></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>
    <section class="s159-own" data-own data-draws="<?php echo esc_attr($line); ?>">
        <h2>Còn con số của bạn?</h2>
        <label>Gõ hai chữ số<input type="text" inputmode="numeric" maxlength="2" value="68" data-own-input></label>
        <div role="status">
            <p class="s159-own-strip" data-own-strip aria-hidden="true"></p>
            <p data-own-say>Số 68 có mặt ở <?php echo (int) $mine; ?> trong <?php echo count($t['draws']); ?> kỳ miền Bắc gần nhất. Trung bình một số bất kỳ có mặt khoảng <?php echo (int) round($base * count($t['draws']) / 100); ?> kỳ.</p>
        </div>
    </section>
<?php endif; ?>
<section class="s159-trays" data-trays>
    <h2>Bằng chứng gốc</h2>
    <div class="s159-trays-tabs">
        <?php foreach (array('mn', 'mt', 'mb') as $i => $region) : ?>
            <button type="button" data-tray="khay-<?php echo esc_attr($region); ?>" aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>"><?php echo esc_html(S159_REGIONS[$region][0]); ?></button>
        <?php endforeach; ?>
    </div>
    <?php foreach (array('mn', 'mt', 'mb') as $region) : ?>
        <?php $list = s159_lot_history($region, 1); ?>
        <div class="s159-tray" id="khay-<?php echo esc_attr($region); ?>">
            <p class="s159-tray-head"><b><?php echo esc_html(S159_REGIONS[$region][0] . ($list['items'] ? ', ' . mb_strtolower(s159_day_label($list['items'][0]['day'])) : '')); ?></b><a href="<?php echo esc_url(s159_url('lot-region', array($region))); ?>">Bảy kỳ gần nhất</a></p>
            <?php echo s159_live('tray-' . $region, $list['items'] ? s159_ui_board($list['items'][0]) : s159_state($list, 'Chưa có kết quả.'), s159_draw_zone(), $list['items'][0]['day'] ?? ''); ?>
            <?php echo s159_countdown(s159_region_next($region), 'Kỳ sau'); ?>
        </div>
    <?php endforeach; ?>
</section>
<?php if ($reads = s159_posts(6)) : ?>
    <section class="s159-drawer">
        <header>
            <h2>Ngăn tư liệu</h2>
            <a href="<?php echo esc_url($posts); ?>">Mở cả ngăn</a>
        </header>
        <?php echo s159_post_grid($reads); ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s159-prose s159-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
