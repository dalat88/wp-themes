<?php
defined('ABSPATH') || exit;

$focus = s235_focus(3);
$deck = array();
foreach (array('win', 'goals', 'both', 'score') as $kind) {
    foreach ($focus['items'] as $m) {
        $deck[] = s235_ask(s235_od_join($m['event']), $kind, $m);
    }
}
$deck = array_values(array_filter($deck));
$known = array_map(fn ($m) => $m['event']['id'], $focus['items']);
$next = s235_od_next(40);
$rest = array();
foreach (array_filter($next['items'], fn ($e) => $e['chance'] && !in_array($e['id'], $known, true)) as $e) {
    $kinds = array('win', 'goals', 'score', 'both');
    $card = s235_ask($e, $kinds[count($rest) % 4]) ?: s235_ask($e, 'win');
    $rest[] = $card;
    if (count($rest) === 12) {
        break;
    }
}
$day = s235_day(-1);
$piles = s235_piles(s235_fb_chances($day, false)['items']);
?>
<section class="s235-desk">
    <div class="s235-desk-in">
        <div class="s235-desk-say">
            <h1>Tip bóng đá viết trên thẻ lật</h1>
            <p>Mặt trước là câu hỏi ai cũng muốn biết trước giờ bóng lăn. Mặt sau là số liệu. Thử đoán trước khi lật.</p>
            <a class="s235-section-link" href="<?php echo esc_url(s235_url('tips')); ?>">Đọc cả trận, không lật thẻ<?php echo s235_icon('go', 16); ?></a>
        </div>
        <?php if ($deck) : ?>
            <div class="s235-deck" data-deck>
                <div class="s235-deck-pile">
                    <?php
                    foreach ($deck as $i => $card) {
                        echo s235_flip($card, 's235-flip-big', $i > 0);
                    }
                    ?>
                </div>
                <div class="s235-deck-keys">
                    <button type="button" data-deal="-1"><?php echo s235_icon('left', 18); ?>Thẻ trước</button>
                    <p aria-live="polite"><b data-deck-now>1</b> / <?php echo count($deck); ?></p>
                    <button type="button" data-deal="1">Thẻ sau<?php echo s235_icon('right', 18); ?></button>
                    <button type="button" class="s235-deck-mix" data-mix>Xáo thẻ</button>
                </div>
            </div>
        <?php else : ?>
            <?php echo s235_none($focus, 'Chưa có trận lớn nào để viết lên thẻ.'); ?>
        <?php endif; ?>
    </div>
</section>
<div class="s235-outer s235-after">
    <?php echo s235_section('Xấp thẻ các trận sắp đá', $rest ? '<div class="s235-cards">' . implode('', array_map('s235_flip', $rest)) . '</div>' : s235_none($next, 'Nguồn chưa có giá cho các trận sắp đá.'), s235_url('predict'), 'Xác suất mọi trận'); ?>
    <?php if ($piles['all'] > 5) : ?>
        <section class="s235-piles">
            <header>
                <h2>Hôm qua đoán theo số liệu thì đúng mấy thẻ?</h2>
                <p>Lấy đội có xác suất thắng cao nhất trước giờ đá rồi so với kết quả ngày <?php echo esc_html(s235_time('d/m', s235_day_ts($day))); ?>.</p>
            </header>
            <?php echo s235_pile('Đúng', 'good', $piles['good'], 'Dễ đoán nhất', $piles['sure']); ?>
            <?php echo s235_pile('Sai', 'bad', $piles['bad'], 'Bất ngờ nhất', $piles['upset']); ?>
        </section>
    <?php endif; ?>
    <?php echo s235_posts_zone('Thẻ đọc thêm', 3); ?>
    <?php echo s235_od_note(); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s235-prose s235-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
