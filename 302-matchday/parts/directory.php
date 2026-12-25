<?php
defined('ABSPATH') || exit;
$md_link = ($args['link'] ?? 'league') === 'standings' ? 'md_standings_url' : 'md_league_url';
$md_groups = md_by_country($args['leagues'] ?? array());
if (!$md_groups) {
    return;
}
?>
<section class="md-frame md-nations" data-directory>
    <header class="md-frame-masthead">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="md-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo md_icon('search'); ?>
            <input type="search" id="md-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="md-frame-middle md-nations-groups">
        <?php foreach ($md_groups as $g) : ?>
            <details class="md-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo md_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($md_link($l)); ?>"><?php echo md_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="md-nations-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="md-areapop" data-cpop aria-labelledby="md-ctrypop-title">
        <header class="md-areapop-masthead">
            <span class="md-areapop-nationflag" data-cpop-flag></span>
            <div><h3 id="md-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="md-areapop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="md-areapop-catalog" data-cpop-list></ul>
    </dialog>
</section>
