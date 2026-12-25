<?php
defined('ABSPATH') || exit;

$list = s163_vl('lotto535', 200);
$days = s163_lotto_days($list['items']);
$halves = array('noon' => array('Kỳ trưa', '13:00'), 'night' => array('Kỳ tối', '21:00'));
$posts = s163_posts(8);
?>
<?php if ($days) : ?>
    <section class="s163-sky" data-sky>
        <h1>Lotto 5/35 trưa và tối</h1>
        <svg class="s163-sky-arc" viewBox="0 0 1600 260" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 250C140 250 220 60 400 60S660 250 800 250 1020 60 1200 60s260 190 400 190"/>
        </svg>
        <span class="s163-sky-sun" aria-hidden="true"></span>
        <span class="s163-sky-moon" aria-hidden="true"></span>
        <svg class="s163-sky-now" width="100%" height="100%" aria-hidden="true">
            <line data-sky-line x1="<?php echo s163_sky_at(); ?>%" y1="0" x2="<?php echo s163_sky_at(); ?>%" y2="100%"/>
            <svg data-sky-tag x="<?php echo s163_sky_at(); ?>%" y="12" width="1" height="28" overflow="visible">
                <rect x="-48" width="96" height="28" rx="14"/>
                <text y="14">Giờ này</text>
            </svg>
        </svg>
        <?php foreach ($halves as $key => [$name, $hour]) : ?>
            <?php
            $draw = s163_lotto_last($days, $key);
            $next = s163_next_draw(array($hour));
            ?>
            <div class="s163-sky-half s163-sky-<?php echo $key; ?>">
                <h2><?php echo $name; ?> <span><?php echo $hour; ?></span></h2>
                <?php if ($draw) : ?>
                    <p><a href="<?php echo esc_url($draw['url']); ?>">#<?php echo esc_html($draw['ky']); ?></a> <?php echo esc_html(s163_day_label($draw['day'])); ?></p>
                    <?php echo s163_trays($draw['numbers'], $draw['special'], 's163-trays-big'); ?>
                <?php endif; ?>
                <?php echo s163_countdown($next, 'Kỳ kế tiếp'); ?>
            </div>
        <?php endforeach; ?>
    </section>
    <section class="s163-diary">
        <h2>Bảy ngày gần đây</h2>
        <ol>
            <?php foreach (array_slice($days, 0, 7, true) as $day => $set) : ?>
                <li>
                    <time datetime="<?php echo esc_attr($day); ?>"><?php echo esc_html(s163_weekday($day, true)); ?><b><?php echo esc_html(s163_time('d/m', s163_day_ts($day))); ?></b></time>
                    <?php foreach ($halves as $key => [$name]) : ?>
                        <div class="s163-diary-<?php echo $key; ?>">
                            <?php if ($set[$key]) : ?>
                                <a href="<?php echo esc_url($set[$key]['url']); ?>" aria-label="<?php echo esc_attr($name . ' #' . $set[$key]['ky']); ?>"><?php echo s163_trays($set[$key]['numbers'], $set[$key]['special']); ?></a>
                            <?php else : ?>
                                <span><?php echo $name; ?> chưa quay</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>
    <?php
    $noon = s163_lotto_count($days, 'noon');
    $night = s163_lotto_count($days, 'night');
    ?>
    <section class="s163-scale">
        <header>
            <h2>Số nào ra trưa, số nào ra tối</h2>
            <p>Trái là <?php echo $noon['draws']; ?> kỳ trưa, phải là <?php echo $night['draws']; ?> kỳ tối, tính năm số chính. Hai bên lệch nhau là do ngẫu nhiên, không phải quy luật để đoán kỳ sau.</p>
        </header>
        <?php echo s163_wings($noon['count'], $night['count']); ?>
    </section>
    <section class="s163-double">
        <?php foreach ($halves as $key => [$name]) : ?>
            <?php $draw = s163_lotto_last($days, $key); ?>
            <div class="s163-double-<?php echo $key; ?>">
                <h2>Số đặc biệt, <?php echo mb_strtolower($name); ?></h2>
                <?php echo s163_posts_bar($key === 'noon' ? $noon['extra'] : $night['extra']); ?>
                <?php if ($draw) : ?>
                    <h3>Giải của kỳ #<?php echo esc_html($draw['ky']); ?></h3>
                    <?php echo s163_prize_table('lotto535', s163_vl_draw('lotto535', $draw['ky'])['items'][0] ?? $draw); ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </section>
    <?php if ($posts) : ?>
        <section class="s163-double s163-double-read">
            <div class="s163-double-noon">
                <h2>Đọc lúc chờ kỳ trưa</h2>
                <?php echo s163_post_grid(array_slice($posts, 0, 4)); ?>
            </div>
            <div class="s163-double-night">
                <h2>Đọc sau kỳ tối</h2>
                <?php echo s163_post_grid(array_slice($posts, 4, 4)); ?>
                <a class="s163-section-link" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài viết<?php echo s163_icon('go', 16); ?></a>
            </div>
        </section>
    <?php endif; ?>
<?php else : ?>
    <div class="s163-holder"><?php echo s163_state($list, 'Nguồn chưa có kỳ Lotto nào.'); ?></div>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s163-prose s163-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
