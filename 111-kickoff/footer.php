<?php
defined('ABSPATH') || exit;
?>
</main>
    <footer class="kf-base">
        <div class="kf-base-inbox">
            <div class="kf-base-splash">
                <div class="kf-base-maker">
                    <?php echo kf_logo('kf-base-logotype'); ?>
                    <p><?php echo esc_html(kf_design('footer_about')); ?></p>
                </div>
                <div class="kf-base-cta">
                    <a class="kf-base-press kf-be-live" href="<?php echo esc_url(kf_url('stream')); ?>"><i class="kf-bullet" aria-hidden="true"></i>Xem trực tiếp</a>
                    <a class="kf-base-press" href="<?php echo esc_url(kf_url('live')); ?>"><?php echo kf_icon('live'); ?>Tỷ số trực tuyến</a>
                </div>
            </div>

            <div class="kf-base-mosaic">
                <?php foreach (kf_menu('foot') as $kf_col) : ?>
                    <nav class="kf-base-colbox" aria-label="<?php echo esc_attr($kf_col['label']); ?>">
                        <h2><?php echo esc_html($kf_col['label']); ?></h2>
                        <ul>
                            <?php foreach ($kf_col['kids'] as $kf_item) : ?>
                                <li><a href="<?php echo esc_url($kf_item['url']); ?>"><?php echo esc_html($kf_item['label']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>
                <?php endforeach; ?>
                <nav class="kf-base-colbox kf-base-cups" aria-label="Giải đấu hàng đầu">
                    <h2>Giải đấu hàng đầu</h2>
                    <ul>
                        <?php foreach (kf_featured() as $kf_id => $kf_lg) : ?>
                            <li><a href="<?php echo esc_url(kf_league_url($kf_lg)); ?>"><span class="kf-base-teamlogo"><?php echo kf_img('leagues', $kf_id, 'Logo ' . $kf_lg['name'], 16); ?></span><?php echo esc_html($kf_lg['name']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            </div>

            <?php if ($kf_social = kf_socials()) : ?>
                <p class="kf-base-networks">
                    <?php foreach ($kf_social as $kf_label => $kf_href) : ?>
                        <a href="<?php echo esc_url($kf_href); ?>" rel="noopener me" target="_blank"><?php echo esc_html($kf_label); ?></a>
                    <?php endforeach; ?>
                </p>
            <?php endif; ?>
            <div class="kf-base-bottom">
                <p class="kf-base-chips"><span>GMT+7</span><span>18+</span><span>Miễn phí</span></p>
                <p class="kf-base-wording">© <?php echo esc_html(kf_today('Y') . ' ' . kf_brand() . '. ' . kf_design('footer_note')); ?></p>
                <nav class="kf-base-lawful" aria-label="Chính sách"><?php echo kf_menu_links('legal'); ?></nav>
                <a class="kf-base-rise" href="#main" aria-label="Lên đầu trang"><?php echo kf_icon('up'); ?></a>
            </div>
        </div>
    </footer>
<?php wp_footer(); ?>
</body>
</html>
