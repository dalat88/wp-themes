<?php
defined('ABSPATH') || exit;

s285_hud_ready(4);
$sets = s285_hud_sets();
$people = s285_hud_people($sets);
$max = s285_hud_max($people);
$best = s285_best_day(5, 4);
?>
<section class="s285-arena">
    <header>
        <h1>Player stats: số liệu cầu thủ bóng&nbsp;đá mùa này</h1>
        <?php if ($people) : ?>
            <p><?php echo count($people); ?> chân sút của <?php echo esc_html(implode(', ', array_column($sets, 'name'))); ?>. Chọn một người để nạp vào bảng chỉ số.</p>
        <?php endif; ?>
    </header>
    <?php if ($people) : ?>
        <div class="s285-dropselect" data-hud>
            <ol class="s285-ladder">
                <?php foreach (array_slice($people, 0, 9) as $i => $p) : ?>
                    <li><a href="<?php echo esc_url(s285_player_url($p['lid'], $p)); ?>" <?php echo s285_hud_data($p); ?><?php echo $i ? '' : ' aria-current="true"'; ?>>
                        <i><?php echo $i + 1; ?></i>
                        <?php echo s285_hud_face($p, 44); ?>
                        <span><b><?php echo esc_html($p['name']); ?></b><small><?php echo esc_html($p['club']['name']); ?></small></span>
                        <strong><?php echo (int) $p['goals']; ?><small> bàn</small></strong>
                    </a></li>
                <?php endforeach; ?>
            </ol>
            <?php echo s285_hud_profile($people[0], $max); ?>
        </div>
        <p class="s285-arena-note">Thanh đầy là mức cao nhất trong <?php echo count($people); ?> người. Nguồn mới chốt số bàn sau <?php echo (int) $max['apps']; ?> trận, số thực tế có thể cao hơn.</p>
    <?php else : ?>
        <?php echo s285_state(s285_fb_scorers((int) S285_SITE['top_leagues'][0]), 'Nguồn chưa gửi số liệu cầu thủ của mùa này.'); ?>
    <?php endif; ?>
</section>
<?php if (count($people) > 1) : ?>
    <section class="s285-pair" data-duel>
        <h2>Đặt hai người cạnh nhau</h2>
        <?php echo s285_hud_duel($people, $sets, $max); ?>
    </section>
    <section class="s285-slot">
        <header>
            <h2>Đá bao nhiêu phút, ghi mấy bàn</h2>
            <p>Mỗi chấm một người. Càng lên cao càng nhiều bàn, càng sang trái càng tốn ít phút.</p>
        </header>
        <ul class="s285-slot-key"><?php foreach ($sets as $i => $set) : ?><li><svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><?php echo s285_hud_dot($i, 8, 8); ?></svg><?php echo esc_html($set['name']); ?></li><?php endforeach; ?></ul>
        <div class="s285-roll" data-scroll><?php echo s285_hud_scatter($sets); ?></div>
    </section>
    <section class="s285-peaks">
        <h2>Ai giữ mức cao nhất</h2>
        <ul>
            <?php foreach (s285_hud_peaks($people) as [$label, $value, $p, $same]) : ?>
                <li>
                    <p><?php echo esc_html($label); ?></p>
                    <strong><?php echo esc_html($value); ?></strong>
                    <div><?php echo s285_hud_face($p, 48); ?><span><a href="<?php echo esc_url(s285_player_url($p['lid'], $p)); ?>"><?php echo esc_html($p['name']); ?></a><small><?php echo esc_html($same ? 'và ' . $same . ' người nữa' : $p['club']['name']); ?></small></span></div>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>
<?php if ($best['items']) : ?>
    <section class="s285-movement">
        <header>
            <h2>Chơi hay nhất <?php echo esc_html(mb_strtolower(s285_day_label($best['day']))); ?></h2>
            <a href="<?php echo esc_url(s285_url('best')); ?>">Bảng điểm đầy đủ</a>
        </header>
        <?php echo s285_best_table($best); ?>
    </section>
<?php endif; ?>
<?php echo s285_posts_zone('Bài đọc', 3); ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s285-prose s285-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
