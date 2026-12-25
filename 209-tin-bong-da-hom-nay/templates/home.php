<?php
defined('ABSPATH') || exit;

$today = s142_fb_day(s142_day());
$last = s142_fb_day(s142_day(-1));
$n = s142_event_counts($today['items']);
$wait = array_values(array_filter($today['items'], fn ($e) => in_array($e['state'], array('ns', 'live'), true)));
$night = array_merge(s142_event_pick($last['items'], 'ft'), s142_event_pick($today['items'], 'ft'));
$posts = s142_posts(4);
$clips = s142_videos('live', $posts ? 3 : 6);
$plates = $posts ? array() : array_splice($clips['items'], 0, 3);
$league = (int) S142_SITE['top_leagues'][0];
$table = s142_fb_table($league);
$teams = s142_fb_teams($league);
$name = $table['league']['name'];
?>
<div class="s142-casing s142-front">
    <section class="s142-front-top">
        <div class="s142-date">
            <p class="s142-date-day"><?php echo esc_html(s142_time('j')); ?></p>
            <p class="s142-date-month">Tháng <?php echo esc_html(s142_time('n')); ?></p>
            <dl>
                <div><dt>Đã xong</dt><dd><?php echo $n['ft']; ?></dd></div>
                <div><dt>Đang đá</dt><dd><?php echo $n['live']; ?></dd></div>
                <div><dt>Chờ bóng lăn</dt><dd><?php echo $n['ns']; ?></dd></div>
            </dl>
        </div>
        <div class="s142-foreword">
            <h1>Tin bóng đá hôm nay</h1>
            <?php foreach ($posts as $i => $p) : ?>
                <?php echo $i === 1 ? '<div class="s142-foreword-under">' : ''; ?>
                <?php echo s142_ui_post($p); ?>
                <?php echo $i > 0 && $i === count($posts) - 1 ? '</div>' : ''; ?>
            <?php endforeach; ?>
            <?php if ($plates) : ?>
                <div class="s142-foreword-plates"><?php echo implode('', array_map('s142_video_card', $plates)); ?></div>
            <?php endif; ?>
        </div>
    </section>
    <?php
    echo s142_live('today', s142_section('Hôm nay đá', $wait ? '<div class="s142-agates">' . s142_agate_groups($wait, 14, 4) . '</div>' : s142_none($today, 'Từ giờ tới nửa đêm không còn trận nào trong lịch.'), s142_url('fixtures'), 'Đủ ' . $n['all'] . ' trận'));
    echo s142_section('Đêm qua trên các sân', $night ? '<div class="s142-agates">' . s142_agate_groups($night, 15, 4) . '</div>' : s142_none($last, 'Đêm qua không có trận nào được chốt tỷ số.'), s142_url('results'), 'Trang tỷ số');
    ?>
    <?php if ($posts) : ?>
        <section class="s142-section">
            <h2 class="s142-stripe"><span>Trang bài đọc</span><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mọi bài</a></h2>
            <div class="s142-desks">
                <?php foreach (s142_post_cats() as $i => $c) : ?>
                    <div class="s142-desks-one">
                        <h3><a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['name']); ?></a></h3>
                        <?php echo implode('', array_map('s142_ui_post', s142_posts(3, $c['slug'], $i === 0 ? 4 : 0))); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
    <div class="s142-back">
        <?php
        echo s142_section('Bảng điểm ' . $name, $table['items'] ? s142_rank_table($table['items'][0], $league, 10, false) : s142_state($table, 'Giải chưa có bảng điểm.'), s142_url('standings'), 'Đủ các giải');
        echo s142_section('Sáu trận gần nhất', $teams['items'] ? s142_form_table($teams['items'], 10) : s142_state($teams, 'Chưa đủ trận để tính phong độ.'), s142_url('form'), 'Phong độ');
        echo s142_section('Ảnh động trong ngày', $clips['items'] ? '<div class="s142-plates">' . implode('', array_map('s142_video_card', $clips['items'])) . '</div>' : s142_state($clips, 'Hôm nay chưa có video.'), s142_url('video'), 'Thêm video');
        ?>
    </div>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s142-prose s142-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
