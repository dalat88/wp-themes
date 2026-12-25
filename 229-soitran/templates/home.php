<?php
defined('ABSPATH') || exit;

$focus = s236_focus(3);
$known = array_map(fn ($m) => $m['event']['id'], $focus['items']);
$next = s236_od_next(40);
$rest = array_slice(array_values(array_filter($next['items'], fn ($e) => $e['chance'] && !in_array($e['id'], $known, true))), 0, 12);
$teams = s236_fb_teams((int) S236_SITE['top_leagues'][0]);
$spines = s236_form_rows($teams['items']);
?>
<section class="s236-room">
    <header>
        <h1>Soi trận dưới ánh đèn bàn</h1>
        <p>Năm trận gần nhất của mỗi đội hiện thành năm chiếc xương sườn. Xương dài là ghi nhiều bàn, xương gãy là trận thua.</p>
    </header>
    <div class="s236-lamp">
        <?php if ($focus['items']) : ?>
            <div class="s236-films">
                <?php
                foreach ($focus['items'] as $i => $m) {
                    echo s236_film($m, $i + 1);
                }
                ?>
            </div>
        <?php else : ?>
            <?php echo s236_state($focus, 'Chưa có tấm phim trận lớn nào để treo lên.'); ?>
        <?php endif; ?>
    </div>
</section>
<div class="s236-shellbox s236-after">
    <?php echo s236_section('Cuộn phim các trận sắp đá', $rest ? '<div class="s236-frames">' . implode('', array_map('s236_frame', $rest, range(1, count($rest)))) . '</div>' : s236_none($next, 'Nguồn chưa có giá cho các trận sắp đá.'), s236_url('odds'), 'Bảng giá cả ngày'); ?>
    <?php if ($spines) : ?>
        <section class="s236-backs">
            <header>
                <h2>Cột sống nào đang thẳng?</h2>
                <p>Mỗi cột là một đội <?php echo esc_html($teams['league']['name']); ?>, sáu đốt là sáu trận, trận mới nhất ở trên cùng. Đốt rộng là thắng, đốt vừa là hoà, đốt lệch là thua.</p>
            </header>
            <ol>
                <?php
                foreach ($spines as $t) {
                    echo s236_back($t);
                }
                ?>
            </ol>
            <a class="s236-section-link" href="<?php echo esc_url(s236_url('form')); ?>">Phong độ các giải khác<?php echo s236_icon('go', 16); ?></a>
        </section>
    <?php endif; ?>
    <?php echo s236_posts_zone('Ghi chú phòng soi', 3); ?>
    <?php echo s236_od_note(); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s236-prose s236-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
