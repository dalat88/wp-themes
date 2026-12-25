<?php
defined('ABSPATH') || exit;

s288_hall_ready();
$seasons = s288_hall_seasons();
$rooms = s288_hall_rooms($seasons);
$star = array_shift($rooms);
$cups = s288_hall_cups();
$fresh = s288_hall_fresh(4);
?>
<section class="s288-grand">
    <div class="s288-grand-text">
        <h1>Kỷ lục bóng&nbsp;đá, trưng bày từng hiện vật</h1>
        <?php if ($star) : ?>
            <p>Phòng này giữ những con số lớn nhất và nhỏ nhất của năm giải vô địch châu Âu, tính từ mùa 2010/11. Chỉ tính các mùa đã đá đủ trận.</p>
            <div class="s288-namebox">
                <h2><?php echo esc_html($star['title']); ?></h2>
                <p><?php echo esc_html(s288_hall_line($star['items'][0])); ?></p>
                <ol><?php foreach (array_slice($star['items'], 1, 4) as $r) : ?><li><b><?php echo esc_html($star['show']($r)); ?></b> <?php echo esc_html(s288_hall_line($r)); ?></li><?php endforeach; ?></ol>
            </div>
        <?php endif; ?>
    </div>
    <?php if ($star) : ?>
        <div class="s288-vitrine">
            <div class="s288-magnifier">
                <?php echo s288_logo($star['items'][0]['team'], 96); ?>
                <strong><?php echo esc_html($star['show']($star['items'][0])); ?></strong>
                <span><?php echo esc_html($star['unit']); ?></span>
            </div>
            <p class="s288-plinth"><?php echo esc_html($star['items'][0]['team']['name']); ?><small>mùa <?php echo esc_html($star['items'][0]['season']); ?></small></p>
        </div>
    <?php else : ?>
        <?php echo s288_state(s288_fb_table(39), 'Nguồn chưa gửi bảng xếp hạng các mùa cũ.'); ?>
    <?php endif; ?>
</section>
<?php if ($rooms) : ?>
    <section class="s288-route">
        <h2>Đi theo mũi tên</h2>
        <ol>
            <?php foreach ($rooms as $room) : ?>
                <li>
                    <article class="s288-case">
                        <div class="s288-magnifier">
                            <?php echo s288_logo($room['items'][0]['team'], 64); ?>
                            <strong><?php echo esc_html($room['show']($room['items'][0])); ?></strong>
                            <span><?php echo esc_html($room['unit']); ?></span>
                        </div>
                        <div class="s288-namebox">
                            <h3><?php echo esc_html($room['title']); ?></h3>
                            <p><?php echo esc_html(s288_hall_line($room['items'][0])); ?></p>
                            <ol><?php foreach (array_slice($room['items'], 1, 2) as $r) : ?><li><b><?php echo esc_html($room['show']($r)); ?></b> <?php echo esc_html(s288_hall_line($r)); ?></li><?php endforeach; ?></ol>
                        </div>
                    </article>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>
<?php endif; ?>
<?php if ($seasons) : ?>
    <section class="s288-columns">
        <header>
            <h2>Hàng cột nhà vô địch</h2>
            <p>Mỗi cột là một mùa, chiều cao là số điểm của đội đứng đầu. Cột màu đồng là mùa nhiều điểm nhất của giải đó. Đức đá 34 trận mỗi mùa. Pháp đá 38 trận tới năm 2023, sau đó 34 trận, riêng mùa 2019/20 dừng sớm nên không có cột.</p>
        </header>
        <?php foreach ($seasons as $set) : ?>
            <h3><?php echo esc_html($set['name']); ?></h3>
            <div class="s288-scroller" data-scroll><?php echo s288_hall_columns($set); ?></div>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
<section class="s288-cabinets">
    <header>
        <h2>Tủ cúp</h2>
        <a href="<?php echo esc_url(s288_url('champions')); ?>">Từng năm, từng trận chung kết</a>
    </header>
    <div>
        <?php foreach ($cups as $name => $count) : ?>
            <article>
                <h3><?php echo esc_html($name); ?></h3>
                <ul><?php foreach (array_slice($count, 0, 5, true) as $team => $n) : ?><li><span><?php echo esc_html((string) $team); ?></span><i aria-hidden="true"><?php echo str_repeat('<svg viewBox="0 0 16 20" width="16" height="20"><path d="M3 1h10v5c0 4-2 6-4 7v3h3v3H4v-3h3v-3C5 12 3 10 3 6z"/></svg>', $n); ?></i><b><?php echo (int) $n; ?><small> lần</small></b></li><?php endforeach; ?></ul>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php if ($fresh) : ?>
    <section class="s288-store">
        <h2>Vừa chuyển về kho</h2>
        <p>Những trận nhiều bàn nhất từ hôm qua tới giờ.</p>
        <div class="s288-grouping-list"><?php echo implode('', array_map('s288_ui_event', $fresh)); ?></div>
    </section>
<?php endif; ?>
<?php echo s288_posts_zone('Sổ lưu bút', 3); ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s288-prose s288-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
