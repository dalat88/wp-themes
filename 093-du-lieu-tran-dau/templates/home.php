<?php
defined('ABSPATH') || exit;

$today = s196_fb_day(s196_day());
$counts = s196_event_counts($today['items']);
$hot = s196_fb_hot(24);
$star = s196_event_pick($hot['items'], 'live')[0] ?? s196_event_pick($hot['items'], 'ns')[0] ?? $hot['items'][0] ?? null;
$done = array_slice(array_reverse(s196_event_pick($hot['items'], 'ft')), 0, 6);
if (count($done) < 6) {
    $past = s196_event_pick($today['items'], 'ft');
    usort($past, fn ($a, $b) => array($b['hot'], $b['ts']) <=> array($a['hot'], $a['ts']));
    $done = array_slice($past, 0, 6);
}
?>
<div class="s196-shellbox s196-nest">
    <section class="s196-expanded">
        <div class="s196-expanded-say">
            <h1>Dữ liệu trận đấu, mở từng lớp hộp</h1>
            <p>Trang này là hộp ngoài cùng. Bên trong có hộp giải, trong hộp giải có hộp trận, trong hộp trận có từng trường số liệu.</p>
            <dl class="s196-expanded-sum">
                <div><dt>Hộp trận hôm nay</dt><dd><?php echo count($today['items']); ?></dd></div>
                <div><dt>Đang lăn bóng</dt><dd><?php echo (int) ($counts['live'] ?? 0); ?></dd></div>
                <div><dt>Đã đóng</dt><dd><?php echo (int) ($counts['ft'] ?? 0); ?></dd></div>
            </dl>
            <p class="s196-expanded-go"><a href="<?php echo esc_url(s196_url('schema')); ?>">Đọc cấu trúc một dòng trận</a><a href="<?php echo esc_url(s196_url('api-docs')); ?>">Xem các đường dẫn JSON</a></p>
        </div>
        <?php echo $star ? s196_unpacked($star) : s196_none($hot, 'Nguồn chưa có trận nổi bật.'); ?>
    </section>
    <section class="s196-nest-part">
        <header>
            <h2>Hộp giải hôm nay</h2>
            <p>Giải nhiều trận hơn được hộp lớn hơn. Đọc lúc <?php echo esc_html(s196_time('H:i', $today['at'])); ?>.</p>
        </header>
        <?php echo $today['items'] ? s196_treemap($today['items']) : s196_state($today, 'Hôm nay nguồn chưa xếp trận nào.'); ?>
    </section>
    <?php if ($done) : ?>
        <section class="s196-nest-part">
            <header>
                <h2>Hộp vừa đóng</h2>
                <p>Bấm vào một hộp để xem các trường bên trong.</p>
            </header>
            <div class="s196-crates"><?php echo implode('', array_map('s196_ui_event', $done)); ?></div>
            <p class="s196-nest-go"><a href="<?php echo esc_url(s196_url('results')); ?>">Tất cả kết quả</a><a href="<?php echo esc_url(s196_url('h2h')); ?>">Đối đầu của các cặp sắp đá</a></p>
        </section>
    <?php endif; ?>
    <?php if ($reads = s196_posts(5)) : ?>
        <section class="s196-nest-part s196-nest-read">
            <header>
                <h2>Góc đọc</h2>
                <p>Bài giải thích về bản ghi trận, kèm giá trị thật và lỗi hay gặp khi đọc số liệu.</p>
                <nav class="s196-shelf" aria-label="Chuyên mục">
                    <?php foreach (s196_post_cats() as $c) : ?>
                        <a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['name']); ?></a>
                    <?php endforeach; ?>
                    <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài viết</a>
                </nav>
            </header>
            <?php echo s196_post_grid($reads); ?>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s196-prose s196-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
