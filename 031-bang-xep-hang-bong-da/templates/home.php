<?php
defined('ABSPATH') || exit;

$stairs = array();
$cups = array();
foreach (S121_SITE['top_leagues'] as $id) {
    $table = s121_fb_table((int) $id);
    if (!$table['items'] || !array_sum(array_map('intval', array_column($table['items'][0]['rows'], 'pl')))) {
        continue;
    }
    if (count($table['items'][0]['rows']) <= 20) {
        $stairs[(int) $id] = $table;
    } else {
        $cups[(int) $id] = $table;
    }
}
$first = reset($stairs);
$next = s121_fb_hot(6, array_map('intval', S121_SITE['top_leagues']));
$posts = s121_posts(6);
?>
<section class="s121-hall">
    <div class="s121-holder s121-hall-in">
        <div class="s121-hall-say">
            <h1>Bảng xếp hạng bóng đá, mỗi đội một bậc</h1>
            <p>Mỗi bậc là một vị trí. Hai đội cùng điểm vẫn có thể khác hạng. Bấm tên nước để đổi giải.</p>
            <nav class="s121-hall-tabs" aria-label="Chọn giải">
                <?php foreach ($stairs as $id => $table) : ?>
                    <a href="<?php echo esc_url(s121_url('standings', array($id, $table['league']['name']))); ?>" data-stair="<?php echo (int) $id; ?>"<?php echo $table === $first ? ' aria-current="true"' : ''; ?>><?php echo esc_html($table['league']['country'] ?: $table['league']['name']); ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
        <?php
        if (!$first) {
            echo s121_gap('Chưa dựng được bậc thang nào', 'Nguồn chưa trả bảng điểm của các giải lớn. Bạn thử tải lại sau ít phút.');
        }
        foreach ($stairs as $id => $table) {
            echo s121_stairs($table, $table === $first);
        }
        ?>
    </div>
</section>
<?php if ($first) : ?>
    <section class="s121-holder s121-gaps">
        <h2>Bước hụt lớn nhất mỗi giải</h2>
        <ol class="s121-gap-list">
            <?php foreach ($stairs as $id => $table) : ?>
                <?php echo s121_widest_gap($table); ?>
            <?php endforeach; ?>
        </ol>
    </section>
<?php endif; ?>
<section class="s121-nextup">
    <div class="s121-holder s121-nextup-in">
        <header class="s121-nextup-head">
            <h2>Trận sắp đá ở các giải có bậc thang</h2>
            <p>Đội nào thắng sẽ bước lên ba điểm. Giờ Việt Nam.</p>
            <a class="s121-button" href="<?php echo esc_url(s121_url('fixtures')); ?>">Lịch từng ngày</a>
        </header>
        <div class="s121-nextup-list">
            <?php echo $next['items'] ? implode('', array_map('s121_ui_event', $next['items'])) : s121_state($next, 'Chưa có trận nào của các giải lớn trong danh sách chờ.'); ?>
        </div>
    </div>
</section>
<?php if ($cups) : ?>
    <section class="s121-holder s121-cups">
        <?php foreach ($cups as $id => $table) : ?>
            <article class="s121-cup-box">
                <h2><a href="<?php echo esc_url(s121_url('standings', array($id, $table['league']['name']))); ?>"><?php echo esc_html($table['league']['name']); ?></a></h2>
                <p><?php echo count($table['items'][0]['rows']); ?> đội chung một bảng, bục dành cho ba đội đầu.</p>
                <?php echo s121_podium(array_slice($table['items'][0]['rows'], 0, 3)); ?>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
<?php if ($posts) : ?>
    <section class="s121-holder s121-read">
        <header>
            <h2>Đọc từng bậc</h2>
            <a class="s121-section-link" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mọi bài<?php echo s121_icon('go', 16); ?></a>
        </header>
        <div class="s121-read-steps"><?php echo implode('', array_map('s121_ui_post', $posts)); ?></div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s121-prose s121-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
