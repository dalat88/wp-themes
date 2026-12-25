<?php
defined('ABSPATH') || exit;

$focus = s131_focus(5);
$lead = $focus['items'][0] ?? null;
$odds = s131_fb_chances(s131_day());
$odds = count($odds['items']) >= 4 ? $odds : s131_fb_chances(s131_day(1));
$posts = s131_posts(9);
$table = s131_fb_table(S131_SITE['top_leagues'][0]);
$read = (string) get_permalink((int) get_option('page_for_posts'));
?>
<div class="s131-container s131-front">
    <article class="s131-feature">
        <?php if ($lead) :
            $e = $lead['event'];
            $share = s131_match_share($lead);
            $names = array($e['home']['name'], 'Hoà', $e['away']['name']);
            ?>
            <header class="s131-feature-head">
                <p class="s131-feature-kicker"><?php echo esc_html($e['league']['name'] . ($e['round'] !== '' ? ', ' . mb_strtolower($e['round']) : '')); ?></p>
                <h1>Nhận định bóng&nbsp;đá: <?php echo esc_html($e['home']['name'] . ' tiếp ' . $e['away']['name']); ?></h1>
                <p class="s131-feature-dek">Bóng lăn lúc <?php echo esc_html(s131_time('H:i', $e['ts']) . ' ' . mb_strtolower(s131_weekday(s131_time('Y-m-d', $e['ts']))) . ', ' . s131_time('d/m', $e['ts']) . ($e['venue'] !== '' ? ' trên sân ' . $e['venue'] : '')); ?>.</p>
            </header>
            <?php if ($share) : ?>
                <figure class="s131-feature-art">
                    <div class="s131-feature-crest"><?php echo s131_logo($e['home'], 72); ?><b><?php echo $share[0]; ?>%</b></div>
                    <?php echo s131_stand($share, $names); ?>
                    <div class="s131-feature-crest"><?php echo s131_logo($e['away'], 72); ?><b><?php echo $share[2]; ?>%</b></div>
                    <figcaption>Khán đài 100 ghế: mỗi ghế là một phần trăm. Đỏ gạch cho <?php echo esc_html($e['home']['name']); ?>, đen cho <?php echo esc_html($e['away']['name']); ?>, xám cho kết quả hoà.</figcaption>
                </figure>
            <?php endif; ?>
            <div class="s131-feature-body">
                <p class="s131-feature-open"><?php echo esc_html(trim(s131_form_say($lead, 'home') . ' ' . s131_form_say($lead, 'away')) ?: 'Nguồn chưa có đủ trận gần đây của hai đội để nói về phong độ.'); ?></p>
                <?php if ($share) : ?>
                    <blockquote class="s131-pull"><b><?php echo $share[1]; ?>%</b> là xác suất hai đội chia điểm. Phần còn lại mới thuộc về hai cửa thắng.</blockquote>
                    <p><?php echo esc_html(s131_share_say($lead, $share)); ?></p>
                <?php endif; ?>
                <p><?php echo esc_html(s131_meet_say($lead)); ?></p>
                <?php if ($e['url'] !== '') : ?>
                    <p><a class="s131-expand" href="<?php echo esc_url($e['url']); ?>">Đọc đủ số liệu của trận</a></p>
                <?php endif; ?>
            </div>
        <?php else : ?>
            <header class="s131-feature-head"><h1>Nhận định bóng đá đọc từ số liệu</h1></header>
            <?php echo s131_state($focus, 'Chưa có cặp đấu nào của các giải lớn sắp diễn ra. Phần bài viết bên dưới vẫn mở như thường.'); ?>
        <?php endif; ?>
    </article>
    <aside class="s131-lateral" aria-labelledby="s131-lateral-name">
        <h2 id="s131-lateral-name">Xác suất <?php echo esc_html(isset($odds['items'][0]) && s131_time('Y-m-d', $odds['items'][0]['ts']) === s131_day() ? 'hôm nay' : 'ngày mai'); ?></h2>
        <?php if ($odds['items']) : ?>
            <p class="s131-lateral-note">Thắng, hoà, thua quy đổi từ giá trước trận. Đây là xác suất, không phải lời khuyên.</p>
            <?php echo implode('', array_map('s131_strip_row', array_slice($odds['items'], 0, 8))); ?>
            <a class="s131-expand" href="<?php echo esc_url(s131_url('predict')); ?>">Mọi trận có xác suất</a>
        <?php else : ?>
            <?php echo s131_state($odds, 'Nguồn chưa có giá trước trận cho hôm nay và ngày mai.'); ?>
        <?php endif; ?>
    </aside>
</div>
<?php if (count($focus['items']) > 1) : ?>
    <section class="s131-container s131-briefs" aria-labelledby="s131-briefs-name">
        <h2 id="s131-briefs-name">Những cặp đọc tiếp</h2>
        <div class="s131-briefs-row">
            <?php foreach (array_slice($focus['items'], 1) as $m) :
                $e = $m['event'];
                $share = s131_match_share($m);
                ?>
                <article class="s131-brief">
                    <p class="s131-brief-when"><?php echo esc_html(s131_weekday(s131_time('Y-m-d', $e['ts'])) . ' ' . s131_time('d/m, H:i', $e['ts'])); ?></p>
                    <h3><?php echo $e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($e['home']['name'] . ' gặp ' . $e['away']['name']) . '</a>' : esc_html($e['home']['name'] . ' gặp ' . $e['away']['name']); ?></h3>
                    <?php echo $share ? s131_strip($share) : ''; ?>
                    <p><?php echo esc_html(trim(s131_form_say($m, 'home') . ' ' . s131_form_say($m, 'away')) ?: s131_meet_say($m)); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
<section class="s131-container s131-journal" aria-labelledby="s131-journal-name">
    <?php if ($posts) : ?>
        <header><h2 id="s131-journal-name">Góc đọc</h2><a class="s131-expand" href="<?php echo esc_url($read); ?>">Toàn bộ bài viết</a></header>
    <?php endif; ?>
    <div class="s131-journal-grid">
        <?php if ($posts) : ?>
            <div class="s131-journal-top"><?php echo implode('', array_map('s131_ui_post', array_slice($posts, 0, 4))); ?></div>
            <div class="s131-journal-list"><?php echo implode('', array_map('s131_ui_post', array_slice($posts, 4))); ?></div>
        <?php endif; ?>
        <div class="s131-journal-table">
            <h3><?php echo esc_html($table['league']['name']); ?></h3>
            <?php echo $table['items'] ? s131_rank_table($table['items'][0], 0, 8, false) : s131_state($table, 'Mùa mới chưa có bảng điểm.'); ?>
            <a class="s131-expand" href="<?php echo esc_url(s131_url('standings')); ?>">Bảng điểm đầy đủ</a>
        </div>
    </div>
</section>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s131-prose s131-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
