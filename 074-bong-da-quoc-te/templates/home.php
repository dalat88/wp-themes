<?php
defined('ABSPATH') || exit;

$day = s145_fb_day(s145_day());
$lands = array();
foreach ($day['items'] as $e) {
    $lands[s145_land_of($e['league'])][] = $e;
}
$known = array_sum(array_map('count', array_diff_key($lands, array('' => 1))));
$fix = s145_url('fixtures');
$say = array(
    'a' => array('Từ V-League tới các sân Trung Đông, ngày bóng đá bắt đầu ở đây trước.', 340, 12),
    'au' => array('Các giải đá tối giờ địa phương, rơi vào đêm và rạng sáng ở Việt Nam.', 39, 10),
    'phi' => array('Chênh Việt Nam từ bốn tới bảy giờ, nhiều trận bắt đầu đúng bữa tối.', 288, 10),
    'my' => array('Bóng lăn khi Việt Nam đã sang buổi sáng hôm sau.', 253, 12),
    'dai-duong' => array('Úc và New Zealand vào giờ bóng đá từ quá trưa của ta.', 188, 8),
);
?>
<section class="s145-dawn">
    <div class="s145-holder">
        <h1>Bóng đá quốc tế</h1>
        <div class="s145-dawn-share">
            <p><?php echo esc_html(s145_weekday(s145_day()) . ' ' . s145_time('d/m') . ': ' . count($day['items']) . ' trận, chia theo châu lục'); ?></p>
            <?php echo $known ? s145_share_bar($lands, $known) : s145_none($day, 'Chưa nước nào có trận trong dữ liệu hôm nay.'); ?>
        </div>
    </div>
</section>
<?php foreach (s145_lands() as $key => $name) : ?>
    <?php
    [$words, $id, $max] = $say[$key];
    $set = array_slice(s145_land_sort($lands[$key] ?? array()), 0, $max);
    $table = count($set) < 4 ? s145_fb_table($id) : array('items' => array());
    ?>
    <section class="s145-sash s145-sash-<?php echo esc_attr($key); ?> s145-hue-<?php echo esc_attr($key); ?>" id="chau-<?php echo esc_attr($key); ?>">
        <div class="s145-sash-say">
            <h2><?php echo esc_html($name); ?></h2>
            <p><?php echo esc_html($words); ?></p>
            <p class="s145-sash-turn">
                <button type="button" data-drift="-1" aria-label="<?php echo esc_attr('Lùi dải ' . $name); ?>"><?php echo s145_icon('left', 22); ?></button>
                <button type="button" data-drift="1" aria-label="<?php echo esc_attr('Tiến dải ' . $name); ?>"><?php echo s145_icon('right', 22); ?></button>
            </p>
        </div>
        <div class="s145-sash-run<?php echo $table['items'] ? ' s145-sash-few' : ''; ?>" data-run tabindex="0" role="group" aria-label="<?php echo esc_attr('Trận ở ' . $name); ?>">
            <?php
            $cards = implode('', array_map('s145_ui_event', $set));
            if (!$set) {
                $cards = '<p class="s145-sash-none">Hôm nay chưa có trận nào ở dải này. Thứ hạng giải lớn nhất của vùng thì có sẵn.</p>';
            }
            echo $table['items'] ? '<div class="s145-sash-cards">' . $cards . '</div>' : $cards;
            if ($table['items']) {
                echo '<div class="s145-sash-rank"><h3>' . esc_html($table['league']['name'] . ' ' . $table['season']) . '</h3><ol>';
                foreach (array_slice($table['items'][0]['rows'], 0, 10) as $r) {
                    echo '<li><i>' . (int) $r['rk'] . '</i>' . s145_who($r['team'], 22) . '<b>' . (int) $r['pts'] . '</b></li>';
                }
                echo '</ol></div>';
            }
            if (count($lands[$key] ?? array()) > $max) {
                echo '<a class="s145-sash-more" href="' . esc_url($fix) . '">Còn ' . (count($lands[$key]) - $max) . ' trận' . s145_icon('go', 22) . '</a>';
            }
            ?>
        </div>
    </section>
<?php endforeach; ?>
<?php if (s145_posts(1)) : ?>
    <section class="s145-holder s145-depth">
        <header>
            <h2>Luật chơi của bóng đá thế giới</h2>
            <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mọi bài</a>
        </header>
        <?php foreach (s145_post_cats() as $c) : ?>
            <?php echo implode('', array_map('s145_ui_post', s145_posts(2, $c['slug']))); ?>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s145-prose s145-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
