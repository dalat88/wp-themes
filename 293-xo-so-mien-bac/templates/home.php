<?php
defined('ABSPATH') || exit;

$list = s153_lot_history('mb', 12);
$draw = $list['items'][0] ?? null;
$sets = $draw ? s153_lot_heads($draw['boards'][0]) : array();
$others = array('mt', 'mn');
?>
<div class="s153-casing s153-court">
    <header class="s153-court-head">
        <h1>Xổ số miền Bắc</h1>
        <?php if ($draw) : ?>
            <p>Kỳ <?php echo esc_html(mb_strtolower(s153_weekday($draw['day'])) . ', ' . s153_time('d/m/Y', s153_day_ts($draw['day']))); ?>, đài <?php echo esc_html($draw['boards'][0]['name']); ?></p>
        <?php endif; ?>
    </header>
    <?php echo s153_live('home', $draw ? s153_ui_board($draw) : s153_none($list, 'Chưa có kỳ miền Bắc nào để treo lên.'), s153_draw_zone(), $draw['day'] ?? ''); ?>
    <div class="s153-court-acts">
        <?php echo s153_flip(); ?>
        <a href="<?php echo esc_url(s153_url('lot-region', array('mb'))); ?>">Bảy kỳ gần nhất</a>
        <a href="<?php echo esc_url(s153_url('lot-ticket')); ?>">Dò vé</a>
    </div>
    <?php echo s153_countdown(s153_region_next('mb'), 'Kỳ kế tiếp mở lúc'); ?>

    <?php if ($draw) : ?>
        <div class="s153-pairing">
            <?php echo s153_couplet($sets, 'head', 'Đầu'); ?>
            <section class="s153-pairing-mid">
                <h2>Giải đặc biệt mười hai tối qua</h2>
                <table>
                    <thead><tr><th scope="col">Ngày</th><th scope="col">Đài</th><th scope="col">Số</th></tr></thead>
                    <tbody>
                        <?php foreach ($list['items'] as $d) : ?>
                            <tr><th scope="row"><a href="<?php echo esc_url(s153_url('lot-region', array('mb', $d['day']))); ?>"><?php echo esc_html(s153_weekday($d['day'], true) . ' ' . s153_time('d/m', s153_day_ts($d['day']))); ?></a></th><td><?php echo esc_html($d['boards'][0]['name']); ?></td><td><?php echo esc_html((string) ($d['boards'][0]['prizes']['db'][0] ?? 'chờ quay')); ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p>Mười hai số này không nối thành quy luật nào. Mỗi tối lồng cầu quay lại từ đầu.</p>
            </section>
            <?php echo s153_couplet($sets, 'end', 'Đuôi'); ?>
        </div>
    <?php endif; ?>

    <section class="s153-wings">
        <h2>Hai miền cùng ngày</h2>
        <div>
            <?php foreach ($others as $region) : ?>
                <?php $near = s153_lot_history($region, 1); ?>
                <article>
                    <h3><?php echo esc_html(S153_REGIONS[$region][0]); ?></h3>
                    <?php if ($near['items']) : ?>
                        <p><?php echo esc_html(s153_day_label($near['items'][0]['day'])); ?></p>
                        <dl>
                            <?php foreach ($near['items'][0]['boards'] as $b) : ?>
                                <div><dt><?php echo esc_html($b['name']); ?></dt><dd><?php echo empty($b['prizes']['db'][0]) ? '<small>chờ quay</small>' : esc_html((string) $b['prizes']['db'][0]); ?></dd></div>
                            <?php endforeach; ?>
                        </dl>
                        <a href="<?php echo esc_url(s153_url('lot-region', array($region))); ?>">Đủ 18 số mỗi đài</a>
                    <?php else : ?>
                        <?php echo s153_state($near, 'Chưa có kỳ nào.'); ?>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($reads = s153_posts(6)) : ?>
        <section class="s153-study">
            <h2>Thư phòng</h2>
            <p>Đọc để hiểu bảng số và tấm vé miền Bắc.</p>
            <?php echo s153_post_grid($reads); ?>
            <a class="s153-button" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài viết</a>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s153-prose s153-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
