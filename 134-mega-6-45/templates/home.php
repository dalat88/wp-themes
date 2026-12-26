<?php
defined('ABSPATH') || exit;

$list = s162_vl('mega645', 30);
$draw = $list['items'][0] ?? null;
$stats = s162_vl_stats('mega645', 100);
$rows = array_map(fn ($d) => array($d['ky'], s162_weekday($d['day']) . ', ' . s162_time('d/m/Y', s162_day_ts($d['day'])), $d['numbers'], s162_money($d['jackpots'][0] ?? 0), $d['url']), $list['items']);
?>
<?php if ($draw) : ?>
    <section class="s162-holder s162-show" data-cage="<?php echo esc_attr((string) wp_json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); ?>">
        <div class="s162-show-say">
            <h1>Kết quả Mega 6/45</h1>
            <p class="s162-show-when" aria-live="polite">Kỳ <a href="<?php echo esc_url($draw['url']); ?>" data-cage-ky>#<?php echo esc_html($draw['ky']); ?></a> <span data-cage-day><?php echo esc_html(s162_weekday($draw['day']) . ', ' . s162_time('d/m/Y', s162_day_ts($draw['day']))); ?></span></p>
            <p class="s162-show-money">Jackpot <b data-cage-money><?php echo esc_html(s162_money($draw['jackpots'][0] ?? 0)); ?></b></p>
            <div class="s162-show-steps">
                <button type="button" data-cage-step="1">Kỳ trước</button>
                <button type="button" data-cage-step="-1" disabled>Kỳ sau</button>
                <span>Lùi được <?php echo count($list['items']) - 1; ?> kỳ</span>
            </div>
            <?php echo s162_countdown($list['next'], 'Lồng quay lại lúc'); ?>
        </div>
        <?php echo s162_cage($draw['numbers']); ?>
        <ol class="s162-drop" aria-label="Sáu số trúng">
            <?php foreach ($draw['numbers'] as $n) : ?>
                <li><?php echo esc_html($n); ?></li>
            <?php endforeach; ?>
        </ol>
    </section>
    <div class="s162-holder s162-run">
        <section>
            <h2>Trúng mấy số thì được gì</h2>
            <div class="s162-run-body s162-run-prize">
                <?php echo s162_prize_table('mega645', s162_vl_draw('mega645', $draw['ky'])['items'][0] ?? $draw); ?>
                <form method="get" action="<?php echo esc_url(s162_url('vl-check')); ?>">
                    <label for="s162-mine">Bạn đang cầm sáu số nào?</label>
                    <input id="s162-mine" type="text" name="so" maxlength="80" placeholder="03 11 19 27 36 44" required>
                    <button type="submit" class="s162-button">Tìm trong 30 kỳ</button>
                </form>
            </div>
        </section>
        <section>
            <h2>Bóng nào đã rơi nhiều</h2>
            <div class="s162-run-body">
                <p><?php echo (int) $stats['draws']; ?> kỳ gần nhất. Vòng mảnh là mức cao nhất, phần đỏ là số lần của chính bóng đó. Kỳ sau mọi bóng lại có cơ hội như nhau.</p>
                <?php echo s162_beads($stats['count']); ?>
                <a class="s162-section-link" href="<?php echo esc_url(s162_url('vl-stats')); ?>">Xem theo 30, 60 hoặc 200 kỳ<?php echo s162_icon('go', 16); ?></a>
            </div>
        </section>
        <?php if ($reads = s162_posts(8)) : ?>
            <section>
                <h2>Kiến thức Mega</h2>
                <div class="s162-run-body">
                    <?php echo s162_post_grid($reads); ?>
                    <a class="s162-section-link" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài về Mega<?php echo s162_icon('go', 16); ?></a>
                </div>
            </section>
        <?php endif; ?>
    </div>
<?php else : ?>
    <div class="s162-holder"><?php echo s162_state($list, 'Nguồn chưa có kỳ Mega nào.'); ?></div>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s162-prose s162-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
