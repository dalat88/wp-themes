<?php
defined('ABSPATH') || exit;

$id = (int) S133_SITE['top_leagues'][0];
$teams = s133_fb_teams($id);
$league = $teams['league']['name'];
$next = array_slice(s133_event_pick($teams['items'] ? s133_fb_league($id)['items'] : array(), 'ns'), 0, 10);
$clashes = implode('', array_slice(array_filter(array_map(fn ($e) => s133_clash($e, $teams['items']), $next)), 0, 4));
$posts = s133_posts(8);
$field = $teams['items'] ? s133_field($teams['items'], $league, false) . s133_field($teams['items'], $league, true) : '';
?>
<section class="s133-slab">
    <div class="s133-slab-in">
        <header class="s133-slab-head">
            <h1>Phân tích bóng&nbsp;đá trên bảng phấn</h1>
            <p>Mỗi nam châm là một đội <?php echo esc_html($league); ?>. <span class="s133-say-wide">Càng gần khung thành bên phải, đội càng ghi nhiều. Càng lên cao, đội càng ít thủng lưới.</span><span class="s133-say-tall">Càng lên cao, đội càng ghi nhiều. Càng sang phải, đội càng ít thủng lưới.</span> Mũi tên vàng chỉ hướng đi trong sáu trận gần nhất.</p>
        </header>
        <?php if ($field !== '') : ?>
            <div class="s133-inputrow-box"><?php echo $field; ?></div>
            <div class="s133-slab-notes">
                <div><h2>Ghi nhiều nhất mỗi trận</h2><?php echo s133_best_list(s133_best($teams['items'], 'gf', true), 'gf'); ?></div>
                <div><h2>Thủng ít nhất mỗi trận</h2><?php echo s133_best_list(s133_best($teams['items'], 'ga', false), 'ga'); ?></div>
                <div class="s133-slab-more">
                    <h2>Xếp bảng cho giải khác</h2>
                    <ul>
                        <?php foreach (array_slice(s133_top_leagues(), 1, 6, true) as $l) : ?>
                            <li><a href="<?php echo esc_url(s133_url('stats', array($l['id'], $l['name']))); ?>"><?php echo esc_html($l['name']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php else : ?>
            <?php echo s133_none($teams, 'Mùa giải chưa đủ trận để xếp nam châm. Mặt bảng sẽ đầy dần sau ba vòng đầu.'); ?>
        <?php endif; ?>
    </div>
</section>
<?php if ($clashes !== '') : ?>
    <section class="s133-outer s133-duels" aria-labelledby="s133-duels-name">
        <div class="s133-duels-say">
            <h2 id="s133-duels-name">Sức công gặp sức thủ</h2>
            <p>Đặt số bàn một đội ghi cạnh số bàn đối thủ để thủng. Nét càng đậm, đội đó ghi càng nhiều ở mùa này.</p>
            <a class="s133-button" href="<?php echo esc_url(s133_url('h2h')); ?>">Xem lịch sử đối đầu</a>
        </div>
        <div class="s133-duels-list"><?php echo $clashes; ?></div>
    </section>
<?php endif; ?>
<?php if ($posts) : ?>
    <section class="s133-outer s133-playbook" aria-labelledby="s133-playbook-name">
        <header>
            <h2 id="s133-playbook-name">Sổ tay của người đứng bảng</h2>
            <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mở cả cuốn</a>
        </header>
        <?php echo s133_post_grid($posts); ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s133-prose s133-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
