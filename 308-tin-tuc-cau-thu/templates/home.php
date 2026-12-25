<?php
defined('ABSPATH') || exit;

$ids = array(39, 140, 135, 78, 61);
$stars = array_values(array_filter(array_map('s149_star', $ids)));
$hot = s149_fb_hot(8, S149_SITE['top_leagues']);
$cats = s149_post_cats();
?>
<section class="s149-dressing">
    <div class="s149-holder">
        <h1>Tin tức cầu thủ</h1>
        <p>Năm chiếc áo dưới đây thuộc về người được nguồn dữ liệu chấm điểm cao nhất trong trận mới nhất của từng giải.</p>
    </div>
    <?php if ($stars) : ?>
        <div class="s149-rack" tabindex="0" role="group" aria-label="Năm chiếc áo">
            <?php
            foreach ($stars as $i => $star) {
                echo s149_jersey($star, $i);
            }
            ?>
        </div>
    <?php endif; ?>
</section>
<section class="s149-holder s149-goals">
    <header>
        <h2>Con số của người ghi bàn</h2>
        <a href="<?php echo esc_url(s149_url('scorers')); ?>">Chân sút hàng đầu</a>
    </header>
    <?php foreach ($ids as $id) : ?>
        <?php
        $list = s149_fb_scorers($id);
        if (!$list['items']) {
            continue;
        }
        $one = $list['items'][0];
        ?>
        <div class="s149-goal">
            <p class="s149-goal-num"><b><?php echo (int) $one['goals']; ?></b><span>bàn</span></p>
            <div class="s149-goal-who">
                <?php if ($one['photo'] !== '') : ?>
                    <img src="<?php echo esc_url($one['photo']); ?>" alt="" width="76" height="76" loading="lazy" decoding="async">
                <?php endif; ?>
                <div>
                    <h3><?php echo esc_html($one['name']); ?></h3>
                    <p><?php echo esc_html($one['club']['name'] . ', ' . $list['league']['name'] . ', sau ' . (int) $one['apps'] . ' trận'); ?></p>
                </div>
            </div>
            <ol>
                <?php foreach (array_slice($list['items'], 1, 3) as $p) : ?>
                    <li><b><?php echo (int) $p['goals']; ?></b><span><?php echo esc_html($p['name']); ?><small><?php echo esc_html($p['club']['name']); ?></small></span></li>
                <?php endforeach; ?>
            </ol>
        </div>
    <?php endforeach; ?>
    <p class="s149-pointer">Nguồn chốt số bàn chậm hơn lịch thi đấu, nên con số thật có thể đã cao hơn.</p>
</section>
<?php if (s149_posts(1)) : ?>
    <section class="s149-mosaic">
        <div class="s149-holder">
            <header>
                <h2>Sau lưng con số</h2>
                <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Vào kho tư liệu</a>
            </header>
            <div class="s149-mosaic-set">
                <?php
                foreach (array(0, 1) as $turn) {
                    foreach ($cats as $c) {
                        echo implode('', array_map('s149_ui_post', s149_posts(1, $c['slug'], $turn)));
                    }
                }
                ?>
            </div>
        </div>
    </section>
<?php endif; ?>
<section class="s149-holder s149-calls">
    <header>
        <h2>Chờ công bố đội hình</h2>
        <a href="<?php echo esc_url(s149_url('lineups')); ?>">Đội hình ra sân</a>
    </header>
    <?php echo $hot['items'] ? s149_live('hot', '<div class="s149-calls-set">' . implode('', array_map('s149_ui_event', $hot['items'])) . '</div>') : s149_state($hot, 'Chưa có trận lớn nào trong hai ngày tới.'); ?>
</section>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s149-prose s149-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
