<?php
defined('ABSPATH') || exit;
$ctx = gokq_ctx();
$data = $ctx['data'];
$result = $data['result'];
get_header();
?>
<div class="gokq-casing">
    <?php echo gokq_page_top(array(array('Xổ số', gokq_url('lottery')), array('Dò vé số')), 'Dò vé số', gokq_seo_text('ticket', 'short')); ?>
    <div class="gokq-layout">
        <div class="gokq-flow">
            <section class="gokq-bay">
                <form class="gokq-lot-fillin" method="get" action="<?php echo esc_url(gokq_url('ticket')); ?>">
                    <label>Số trên vé<input name="ve" inputmode="numeric" pattern="[0-9]{5,6}" maxlength="6" required autocomplete="off" placeholder="5 hoặc 6 chữ số" value="<?php echo esc_attr($data['ticket']); ?>"></label>
                    <label>Đài mở thưởng
                        <select name="dai" required>
                            <option value="">Chọn đài</option>
                            <option value="mien-bac"<?php selected($data['slug'], 'mien-bac'); ?>>Miền Bắc</option>
                            <?php foreach (array('mt', 'mn') as $region) : ?>
                                <optgroup label="<?php echo esc_attr(gokq_lottery_name($region)); ?>">
                                    <?php foreach (gokq_lot_region_provinces($region) as $slug => $p) : ?>
                                        <option value="<?php echo esc_attr($slug); ?>"<?php selected($data['slug'], $slug); ?>><?php echo esc_html($p['name']); ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Ngày mở thưởng<input type="date" name="ngay" required min="<?php echo esc_attr(gokq_lot_min_date()); ?>" max="<?php echo esc_attr(gokq_lot_today()); ?>" value="<?php echo esc_attr($data['date']); ?>"></label>
                    <button type="submit" class="gokq-trigger gokq-so-live">Dò vé</button>
                </form>
                <?php if ($result) : ?>
                    <div class="gokq-lot-answer<?php echo !empty($result['wins']) ? ' gokq-so-win' : ''; ?>" role="status">
                        <?php if (isset($result['error'])) : ?>
                            <p><?php echo esc_html($result['error']); ?></p>
                        <?php elseif ($result['wins']) : ?>
                            <p><b>Vé <?php echo esc_html($data['ticket']); ?> trúng:</b></p>
                            <ul>
                                <?php foreach ($result['wins'] as $win) : ?>
                                    <li><?php echo esc_html($win['label']); ?> (số <?php echo esc_html($win['number']); ?>): <b><?php echo esc_html(number_format($win['value'], 0, ',', '.')); ?>đ</b></li>
                                <?php endforeach; ?>
                            </ul>
                            <p>Giá trị tính cho vé mệnh giá 10.000đ, chưa trừ thuế. Hãy đối chiếu lại với công ty xổ số trước khi đổi thưởng.</p>
                        <?php elseif (!$result['complete']) : ?>
                            <p>Vé <?php echo esc_html($data['ticket']); ?> chưa trùng giải nào đã quay. Đài đang quay, bạn dò lại khi đủ giải.</p>
                        <?php else : ?>
                            <p>Vé <?php echo esc_html($data['ticket']); ?> không trúng giải nào.</p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </section>
            <section class="gokq-bay">
                <header class="gokq-bay-masthead"><h2>Cơ cấu giải cho vé 10.000đ</h2></header>
                <div class="gokq-bay-content gokq-two">
                    <?php foreach (array('mb' => 'Miền Bắc', 'mn' => 'Miền Trung, miền Nam') as $region => $label) : ?>
                        <table class="gokq-lot-prizes">
                            <caption><?php echo esc_html($label); ?></caption>
                            <thead><tr><th scope="col">Giải</th><th scope="col">Trùng</th><th scope="col">Giá trị</th></tr></thead>
                            <tbody>
                                <?php foreach (gokq_lot_ticket_prizes($region) as $p) : ?>
                                    <tr><th scope="row"><?php echo esc_html($p['label']); ?></th><td><?php echo (int) $p['digits']; ?> số</td><td><?php echo esc_html(number_format($p['value'], 0, ',', '.')); ?>đ</td></tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php echo gokq_intro('ticket'); ?>
        </div>
        <aside class="gokq-colbox"><?php echo gokq_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
