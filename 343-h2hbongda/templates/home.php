<?php
defined('ABSPATH') || exit;

s282_bridge_ready(3);
$focus = s282_focus(3);
$known = array_map(fn ($m) => $m['event']['id'], $focus['items']);
$next = s282_bridge_next($known, 10);
$main = array_shift($focus['items']);
$fresh = s282_stories_fresh(6, S282_SITE['top_leagues']);
?>
<div class="s282-banks">
    <section class="s282-preface">
        <h1>Đối đầu bóng&nbsp;đá, mỗi lần gặp là một nhịp cầu</h1>
        <?php if ($main) : ?>
            <?php echo s282_bridge($main, 10, true); ?>
        <?php else : ?>
            <?php echo s282_none($focus, 'Chưa có cặp đấu lớn nào sắp diễn ra.'); ?>
        <?php endif; ?>
    </section>
    <?php if ($focus['items']) : ?>
        <div class="s282-lesser">
            <?php
            foreach ($focus['items'] as $m) {
                echo s282_bridge($m, 6);
            }
            ?>
        </div>
    <?php endif; ?>
    <div class="s282-shores">
        <section>
            <header class="s282-shore-head">
                <h2>Sắp qua cầu</h2>
                <a href="<?php echo esc_url(s282_url('fixtures')); ?>">Lịch thi đấu</a>
            </header>
            <?php echo $next['items'] ? s282_by_day($next['items']) : s282_state($next, 'Nguồn chưa xếp thêm trận nào.'); ?>
        </section>
        <section>
            <header class="s282-shore-head">
                <h2>Vừa thêm một nhịp</h2>
                <a href="<?php echo esc_url(s282_url('results')); ?>">Kết quả</a>
            </header>
            <?php if ($fresh['items']) : ?>
                <ol class="s282-logs">
                    <?php foreach ($fresh['items'] as $s) : ?>
                        <li>
                            <b><?php echo esc_html($s['event']['home']['score'] . '-' . $s['event']['away']['score']); ?></b>
                            <h3><?php echo $s['event']['url'] !== '' ? '<a href="' . esc_url($s['event']['url']) . '">' . esc_html($s['title']) . '</a>' : esc_html($s['title']); ?></h3>
                            <p><?php echo esc_html($s['text']); ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php else : ?>
                <?php echo s282_state($fresh, 'Hai ngày qua các giải lớn chưa có trận nào kết thúc.'); ?>
            <?php endif; ?>
        </section>
    </div>
    <?php echo s282_posts_zone('Chuyện hai bờ', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s282-prose s282-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
