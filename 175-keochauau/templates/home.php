<?php
defined('ABSPATH') || exit;

$next = s226_od_next(400, 0);
$live = s226_od_live();
$set = array_values(array_filter($next['items'], fn ($e) => !empty($e['od']['mw'])));
$rows = array_slice($set, 1, 14);
usort($rows, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$moves = s226_od_moves($set, 60);
$tables = '';
foreach (array_slice(S226_SITE['top_leagues'], 0, 3) as $league) {
    $table = s226_fb_table($league);
    $tables .= $table['items'] ? '<div class="s226-apse-item"><h3>' . esc_html($table['league']['name']) . '</h3>' . s226_rank_table($table['items'][0], $league, 6, false) . '</div>' : '';
}
$clips = s226_videos('latest', 3);
?>
<div class="s226-facade">
    <header class="s226-facade-head">
        <h1>Kèo châu Âu hôm nay</h1>
        <p>Mỗi trận đi qua ba cửa: chủ nhà thắng, hoà, đội khách thắng. Cửa có giá thấp nhất được thắp đèn vàng.</p>
    </header>
    <?php echo s226_home_live($live); ?>
    <?php if ($set) : ?>
        <div class="s226-arcade">
            <?php
            echo s226_gate($set[0]);
            echo implode('', array_map('s226_crossing', $rows));
            ?>
        </div>
        <?php echo s226_steps($set); ?>
        <p class="s226-facade-more"><a class="s226-button" href="<?php echo esc_url(s226_url('odds')); ?>">Đủ ba cửa của mọi trận</a></p>
    <?php else : ?>
        <?php echo s226_none($next, 'Nguồn chưa mở giá 1X2 cho hôm nay và ngày mai.'); ?>
    <?php endif; ?>
</div>
<div class="s226-court">
    <?php
    echo s226_od_note();
    echo $moves ? s226_section('Cửa nào đang được kéo giá', s226_pulls($moves), s226_url('odds-moves'), 'Mọi biến động') : '';
    echo $tables !== '' ? s226_section('Sáu đội đầu ba giải', '<div class="s226-apse">' . $tables . '</div>', s226_url('standings'), 'Bảng đầy đủ') : '';
    echo s226_posts_zone('Bài về giá 1X2', 4);
    echo s226_section('Video trong ngày', $clips['items'] ? s226_video_grid($clips) : '');
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s226-prose s226-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
