<?php
defined('ABSPATH') || exit;

$list = s134_focus(7);
[$m, $ranked] = s134_pick_subject($list['items']);
$rest = array_filter($list['items'], fn ($x) => $m && $x['event']['id'] !== $m['event']['id']);
$done = array_slice(array_reverse(s134_event_pick(s134_fb_league((int) S134_SITE['top_leagues'][0])['items'], 'ft')), 0, 6);
$cats = s134_post_cats();
?>
<section class="s134-scope">
    <?php if ($m) :
        $e = $m['event'];
        $parts = s134_match_parts($m);
        $met = s134_h2h_count($m);
        ?>
        <header class="s134-scope-head">
            <h1>Phân tích trận đấu: <?php echo esc_html($e['home']['name'] . ' và ' . $e['away']['name']); ?></h1>
            <p><?php echo $ranked ? 'Cặp có tổng thứ hạng cao nhất trong các trận lớn sắp đá, nên được đưa lên kính trước.' : 'Trận gần nhất trong nhóm giải trang theo dõi.'; ?></p>
        </header>
        <div class="s134-scope-stage">
            <?php echo s134_rings(); ?>
            <?php echo s134_orbit($m, 'home'); ?>
            <div class="s134-lens">
                <p class="s134-lens-top"><?php echo esc_html($e['league']['name']); ?><br><?php echo esc_html($e['round']); ?></p>
                <div class="s134-lens-pair">
                    <div><?php echo s134_logo($e['home'], 84); ?><h2><?php echo esc_html($e['home']['name']); ?></h2></div>
                    <div><?php echo s134_logo($e['away'], 84); ?><h2><?php echo esc_html($e['away']['name']); ?></h2></div>
                </div>
                <p class="s134-lens-time"><strong><?php echo esc_html(s134_time('H:i', $e['ts'])); ?></strong><span><?php echo esc_html(s134_day_label(s134_time('Y-m-d', $e['ts']))); ?></span></p>
                <?php if ($e['url'] !== '') : ?>
                    <a class="s134-button" href="<?php echo esc_url($e['url']); ?>">Soi trận này</a>
                <?php endif; ?>
            </div>
            <?php echo s134_orbit($m, 'away'); ?>
        </div>
        <dl class="s134-read">
            <div>
                <dt>Xác suất trước trận</dt>
                <dd><?php echo $parts ? '<b>' . $parts[0] . '%</b> chủ nhà, <b>' . $parts[1] . '%</b> hoà, <b>' . $parts[2] . '%</b> khách' : 'Nguồn chưa có giá để quy đổi'; ?></dd>
            </div>
            <div>
                <dt>Những lần gặp trước</dt>
                <dd><?php echo $met['all'] ? '<b>' . $met['home'] . '</b> chủ nhà thắng, <b>' . $met['draw'] . '</b> hoà, <b>' . $met['away'] . '</b> khách thắng' : 'Chưa có trận nào trong dữ liệu'; ?></dd>
            </div>
            <div>
                <dt>Sân đấu</dt>
                <dd><?php echo esc_html($e['venue'] !== '' ? $e['venue'] : 'Nguồn chưa ghi sân'); ?></dd>
            </div>
        </dl>
    <?php else : ?>
        <header class="s134-scope-head"><h1>Phân tích trận đấu dưới kính lúp</h1></header>
        <div class="s134-shellbox"><?php echo s134_state($list, 'Bảy ngày tới chưa có trận nào của các giải lớn để đưa lên kính.'); ?></div>
    <?php endif; ?>
</section>
<div class="s134-shellbox s134-bench">
    <section aria-labelledby="s134-bench-next">
        <header class="s134-bench-head"><h2 id="s134-bench-next">Chờ lên kính</h2><a href="<?php echo esc_url(s134_url('fixtures')); ?>">Lịch từng ngày</a></header>
        <?php echo $rest ? implode('', array_map(fn ($x) => s134_ui_event($x['event']), $rest)) : s134_none($list, 'Chưa có trận kế tiếp.'); ?>
    </section>
    <section aria-labelledby="s134-bench-done">
        <header class="s134-bench-head"><h2 id="s134-bench-done">Vừa đá xong</h2><a href="<?php echo esc_url(s134_url('results')); ?>">Kết quả từng ngày</a></header>
        <?php echo $done ? implode('', array_map('s134_ui_event', $done)) : s134_gap('Mùa mới chưa có kết quả', 'Các trận đã xong sẽ nằm ở cột này.'); ?>
    </section>
</div>
<?php if (s134_posts(1)) : ?>
    <section class="s134-phases" aria-labelledby="s134-phases-name">
        <div class="s134-shellbox">
            <header class="s134-bench-head"><h2 id="s134-phases-name">Đọc trận theo từng chặng</h2><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Kho tư liệu</a></header>
            <div class="s134-phases-line">
                <?php foreach (array_slice($cats, 0, 3) as $c) : ?>
                    <div class="s134-phase">
                        <h3><a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['name']); ?></a></h3>
                        <?php echo implode('', array_map('s134_ui_post', s134_posts(3, $c['slug']))); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s134-prose s134-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
