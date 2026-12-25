<?php
defined('ABSPATH') || exit;

s281_lab_ready();
$tubes = s281_lab_tubes();
$league = (int) S281_SITE['top_leagues'][0];
$season = s281_fb_league($league);
$teams = s281_fb_teams($league)['items'];
$name = $season['league']['name'];
$year = s281_fb_season_name($league, $season['season']);
$marks = s281_lab_marks($season['items']);
$wait = count(s281_event_pick($season['items'], 'unk'));
$fresh = s281_lab_fresh(12);
$high = $tubes['items'][0] ?? null;
$low = $tubes['items'] ? $tubes['items'][count($tubes['items']) - 1] : null;
?>
<div class="s281-lab">
    <section class="s281-rig">
        <div class="s281-rig-say">
            <h1>Thống kê bóng&nbsp;đá, đong từng giải</h1>
            <?php if ($high) : ?>
                <p>Mực chất lỏng là số bàn trung bình một trận. <?php echo esc_html($high['name']); ?> đang đầy nhất với <b><?php echo s281_number($high['value'], 2); ?></b> bàn, <?php echo esc_html($low['name']); ?> vơi nhất, <b><?php echo s281_number($low['value'], 2); ?></b> bàn.</p>
                <?php echo s281_stamp($tubes); ?>
            <?php else : ?>
                <?php echo s281_none($tubes, 'Các giải lớn chưa có trận nào để đong.'); ?>
            <?php endif; ?>
        </div>
        <?php if ($high) : ?>
            <ol class="s281-tubes"><?php echo implode('', array_map('s281_lab_tube', $tubes['items'])); ?></ol>
        <?php endif; ?>
    </section>
    <?php if ($marks) : ?>
        <section class="s281-period">
            <div class="s281-period-head">
                <h2>Bảng tuần hoàn chỉ số</h2>
                <p><?php echo esc_html($name . ' mùa ' . $year . ', ' . $marks[0][3] . ' trận đã chốt tỷ số' . ($wait ? ', ' . $wait . ' trận nguồn chưa chốt' : '') . '.'); ?></p>
                <ul><li class="s281-atom-goal">Bàn thắng</li><li class="s281-atom-end">Kết quả</li><li class="s281-atom-game">Thế trận</li></ul>
            </div>
            <?php echo s281_lab_table($marks); ?>
        </section>
        <div class="s281-pair">
            <section class="s281-beaker">
                <h2>Cốc kết quả</h2>
                <p>Cứ một trăm trận <?php echo esc_html($name); ?> thì chia ra thế này.</p>
                <?php echo s281_lab_beaker($season['items']); ?>
            </section>
            <section class="s281-spectrum">
                <h2>Mỗi trận có mấy bàn</h2>
                <p>Số trận theo tổng bàn thắng của hai đội.</p>
                <?php echo s281_lab_spectrum($season['items']); ?>
            </section>
        </div>
        <section class="s281-map">
            <header>
                <h2>Đội nào công mạnh, đội nào thủ chắc</h2>
                <a href="<?php echo esc_url(s281_url('stats')); ?>">Số liệu từng đội</a>
            </header>
            <?php echo s281_lab_map($teams); ?>
        </section>
    <?php else : ?>
        <?php echo s281_none($season, 'Giải đầu danh sách chưa có trận nào kết thúc.'); ?>
    <?php endif; ?>
    <section class="s281-samples">
        <header>
            <h2>Mẫu vừa thu về</h2>
            <a href="<?php echo esc_url(s281_url('results')); ?>">Kết quả mười ngày</a>
        </header>
        <?php echo $fresh['items'] ? '<div class="s281-grouping-list">' . implode('', array_map('s281_ui_event', $fresh['items'])) . '</div>' : s281_state($fresh, 'Hai ngày qua chưa có trận nào chốt tỷ số.'); ?>
    </section>
    <?php echo s281_posts_zone('Sổ ghi chép', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s281-prose s281-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
