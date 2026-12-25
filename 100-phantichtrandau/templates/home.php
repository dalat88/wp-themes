<?php
defined('ABSPATH') || exit;

$focus = s234_focus(1);
$main = $focus['items'][0] ?? null;
$next = s234_od_next(40);
$rest = array_slice(array_values(array_filter($next['items'], fn ($e) => $e['chance'] && (!$main || $e['id'] !== $main['event']['id']))), 0, 9);
$season = s234_fb_league((int) S234_SITE['top_leagues'][0]);
$n = s234_fb_totals(s234_fb_counted($season['items']));
?>
<section class="s234-worldmap">
    <header>
        <h1>Phân tích trận đấu qua tám bộ phận</h1>
        <p>Một trận bóng được mở ra như tranh giải phẫu. Đi theo đường chỉ để biết mỗi con số nằm ở đâu và nặng bao nhiêu.</p>
    </header>
    <?php echo $main ? s234_anatomy($main) : s234_none($focus, 'Chưa có trận lớn nào sắp đá để mổ xẻ.'); ?>
</section>
<div class="s234-casing s234-slides-zone">
    <?php echo s234_section('Tiêu bản các trận sắp đá', $rest ? '<div class="s234-slides">' . implode('', array_map('s234_slide', $rest, range(2, count($rest) + 1))) . '</div>' : s234_none($next, 'Nguồn chưa có giá cho trận nào sắp đá.'), s234_url('tips'), 'Phân tích trận lớn'); ?>
    <?php if ($n['done']) : ?>
        <section class="s234-cycle">
            <div>
                <h2>Xương sống của một mùa giải</h2>
                <p><?php echo esc_html($season['league']['name']); ?> đã chốt <?php echo (int) $n['done']; ?> trận, trung bình <?php echo esc_html(s234_number($n['goals'] / $n['done'], 2)); ?> bàn. Mỗi đốt sống là một tổng số bàn thắng, đốt càng rộng thì càng hay gặp.</p>
                <dl>
                    <div><dt>Chủ nhà thắng</dt><dd><?php echo round(100 * $n['home'] / $n['done']); ?>%</dd></div>
                    <div><dt>Hoà</dt><dd><?php echo round(100 * $n['draw'] / $n['done']); ?>%</dd></div>
                    <div><dt>Khách thắng</dt><dd><?php echo round(100 * $n['away'] / $n['done']); ?>%</dd></div>
                    <div><dt>Hai đội cùng ghi bàn</dt><dd><?php echo round(100 * $n['both'] / $n['done']); ?>%</dd></div>
                </dl>
                <a class="s234-section-link" href="<?php echo esc_url(s234_url('stats')); ?>">Số liệu từng đội<?php echo s234_icon('go', 16); ?></a>
            </div>
            <?php echo s234_spine($n); ?>
        </section>
    <?php endif; ?>
    <?php echo s234_posts_zone('Ghi chép phòng mổ', 4); ?>
    <?php echo s234_od_note(); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s234-prose s234-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
