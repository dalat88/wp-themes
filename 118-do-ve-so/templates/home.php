<?php
defined('ABSPATH') || exit;

$belt = s169_belt();
$ledger = s169_ledger();
?>
<section class="s169-casing s169-hatch">
    <h1>Dò vé số</h1>
    <p>Gõ dãy số, chọn đài và ngày. Kết quả hiện ngay dưới ô nhập.</p>
    <?php echo s169_ticket_form(); ?>
</section>
<?php echo $belt !== '' ? $belt : '<div class="s169-casing">' . s169_state(S169_Feed::get('lottery/region/mn.json'), 'Nguồn chưa trả về kỳ quay nào.') . '</div>'; ?>
<section class="s169-casing s169-manual">
    <header>
        <h2>So từ số cuối ngược lên</h2>
        <p>Ô xanh là phần phải khớp với vé. Gõ số vào ô nhập phía trên, các ô dưới đây sẽ điền theo.</p>
    </header>
    <?php
    echo s169_tail_guide('mn', 'Vé miền Nam, miền Trung', 'Sáu chữ số, chín hạng giải.');
    echo s169_tail_guide('mb', 'Vé miền Bắc', 'Năm chữ số, tám hạng giải.');
    ?>
</section>
<?php if ($ledger !== '') : ?>
    <section class="s169-casing s169-past">
        <header class="s169-section-head">
            <h2 class="s169-section-title">Vé của ngày nào, mở bảng ngày đó</h2>
            <a class="s169-section-link" href="<?php echo esc_url(s169_url('lot-day')); ?>">Chọn ngày khác<?php echo s169_icon('go', 16); ?></a>
        </header>
        <?php echo $ledger; ?>
    </section>
<?php endif; ?>
<?php if ($reads = s169_posts(8)) : ?>
    <div class="s169-casing s169-mailbox">
        <?php echo s169_section('Thư hướng dẫn', s169_post_grid($reads), (string) get_permalink((int) get_option('page_for_posts')), 'Mở cả hộp thư'); ?>
    </div>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s169-prose s169-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
