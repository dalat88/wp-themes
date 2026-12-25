<?php
defined('ABSPATH') || exit;
$bzsa_link = ($args['link'] ?? 'league') === 'standings' ? 'bzsa_standings_url' : 'bzsa_league_url';
$bzsa_groups = bzsa_by_country($args['leagues'] ?? array());
if (!$bzsa_groups) {
    return;
}
?>
<section class="bzsa-block bzsa-nations" data-directory>
    <header class="bzsa-block-masthead">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bzsa-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bzsa_icon('search'); ?>
            <input type="search" id="bzsa-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bzsa-block-inner bzsa-nations-groups">
        <?php foreach ($bzsa_groups as $g) : ?>
            <details class="bzsa-homeland" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bzsa_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bzsa_link($l)); ?>"><?php echo bzsa_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bzsa-nations-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bzsa-nationbox" data-cpop aria-labelledby="bzsa-ctrypop-title">
        <header class="bzsa-nationbox-masthead">
            <span class="bzsa-nationbox-nationflag" data-cpop-flag></span>
            <div><h3 id="bzsa-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bzsa-nationbox-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bzsa-nationbox-stack" data-cpop-list></ul>
    </dialog>
</section>
