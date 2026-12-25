<?php
defined('ABSPATH') || exit;

$list = s136_today(9);
$lead = $list['items'][0] ?? null;
$sheet = $lead ? s136_fb_match((int) $lead['league']['id'], (int) $lead['id']) : array('event' => null);
$rest = array_slice($list['items'], $sheet['event'] ? 1 : 0, 8);
$day = s136_fb_day(s136_day());
$n = s136_event_counts($day['items']);
$done = s136_event_pick($day['items'], 'ft');
usort($done, fn ($a, $b) => array(-$a['hot'], $a['ts']) <=> array(-$b['hot'], $b['ts']));
$posts = s136_posts(5);
?>
<div class="s136-cork">
    <section class="s136-pinned">
        <div class="s136-pinned-note">
            <h1>Nhận định trận đấu hôm&nbsp;nay</h1>
            <p class="s136-pinned-day"><?php echo esc_html(s136_weekday(s136_day())); ?>, <?php echo esc_html(s136_time('d/m')); ?></p>
            <p>Còn <b><?php echo $n['ns']; ?></b> trận chưa đá, <b><?php echo $n['live']; ?></b> trận đang chạy, <b><?php echo $n['ft']; ?></b> trận đã gạch tên.</p>
            <a href="<?php echo esc_url(s136_url('fixtures')); ?>">Lật cả xấp giấy hôm nay</a>
        </div>
        <?php if ($sheet['event']) :
            $e = $sheet['event'];
            ?>
            <article class="s136-draft">
                <p class="s136-draft-where"><?php echo esc_html($e['league']['name'] . ($e['venue'] !== '' ? ', sân ' . $e['venue'] : '')); ?></p>
                <h2><span><?php echo s136_logo($e['home'], 52) . esc_html($e['home']['name']); ?></span><b><?php echo esc_html(s136_time('H:i', $e['ts'])); ?></b><span><?php echo s136_logo($e['away'], 52) . esc_html($e['away']['name']); ?></span></h2>
                <div class="s136-draft-body">
                    <dl><?php foreach (s136_jottings($sheet) as [$name, $text]) : ?><div><dt><?php echo esc_html($name); ?></dt><dd><?php echo esc_html($text); ?></dd></div><?php endforeach; ?></dl>
                    <div>
                        <?php echo s136_stroke($lead['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])); ?>
                        <p>Phần trăm đổi từ giá 1X2 của nguồn, chỉ là xác suất.</p>
                        <?php if ($e['url'] !== '') : ?><a href="<?php echo esc_url($e['url']); ?>">Đọc trọn bản nháp</a><?php endif; ?>
                    </div>
                </div>
            </article>
        <?php else : ?>
            <div class="s136-draft s136-draft-blank"><?php echo s136_state($list, 'Hôm nay nguồn chưa có trận nào kèm xác suất. Tờ nháp này sẽ được viết khi có dữ liệu.'); ?></div>
        <?php endif; ?>
    </section>
    <?php if ($rest) : ?>
        <section class="s136-wall" aria-labelledby="s136-wall-name">
            <header class="s136-tape-head"><h2 id="s136-wall-name">Các trận khác trên bảng</h2><a href="<?php echo esc_url(s136_url('predict')); ?>">Mọi mẩu nhận định</a></header>
            <div class="s136-tips"><?php echo implode('', array_map('s136_chance_card', $rest)); ?></div>
        </section>
    <?php endif; ?>
    <div class="s136-lower">
        <section class="s136-receipt" aria-labelledby="s136-receipt-name">
            <h2 id="s136-receipt-name">Đã gạch hôm nay</h2>
            <?php if ($done) : ?>
                <ol>
                    <?php foreach (array_slice($done, 0, 9) as $e) : ?>
                        <li><span><?php echo $e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($e['home']['name'] . ' gặp ' . $e['away']['name']) . '</a>' : esc_html($e['home']['name'] . ' gặp ' . $e['away']['name']); ?></span><b><?php echo esc_html(str_replace(' ', '', s136_event_score($e, '-'))); ?></b></li>
                    <?php endforeach; ?>
                </ol>
            <?php else : ?>
                <p>Chưa trận nào xong. Tỷ số sẽ được ghi vào đây khi hết giờ.</p>
            <?php endif; ?>
            <a href="<?php echo esc_url(s136_url('live')); ?>">Xem trận đang chạy</a>
        </section>
        <?php if ($posts) : ?>
            <section class="s136-stack" aria-labelledby="s136-stack-name">
                <header class="s136-tape-head"><h2 id="s136-stack-name">Giấy ghi cách đọc trận</h2><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Cả tập giấy</a></header>
                <?php echo s136_post_grid($posts); ?>
            </section>
        <?php endif; ?>
    </div>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s136-prose s136-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
