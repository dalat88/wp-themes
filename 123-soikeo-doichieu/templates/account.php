<?php
defined('ABSPATH') || exit;
$data = skdcc_account_state();
$user = $data['user'];
$notice = $data['notice'];
$name = $user->display_name ?: $user->user_login;
$av = skdcc_avatar((int) $user->ID);
$current = (string) get_user_meta($user->ID, 'skdc_avatar', true);
$hue = abs(crc32($name)) % 360;
global $wpdb;
$sent = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . skdcc_chat_table() . ' WHERE user_id = %d', $user->ID));
$role = current_user_can('edit_others_posts') ? 'Quản trị viên' : (current_user_can('edit_posts') ? 'Biên tập viên' : 'Thành viên');
wp_enqueue_script('skdc-member');
get_header();
?>
<?php $tab = $data['tab']; ?>
<div class="skdc-outer skdc-holder" data-account data-api="<?php echo esc_url(rest_url('skdcc/v1/chat/avatar')); ?>" data-nonce="<?php echo esc_attr(wp_create_nonce('wp_rest')); ?>">
    <?php echo apply_filters('skdcc_account_crumbs', ''); ?>

    <section class="skdc-holder-hero">
        <label class="skdc-holder-photo" title="Đổi ảnh đại diện">
            <span class="skdc-holder-av<?php echo !empty($av['e']) ? ' skdc-sta-emoji' : ''; ?><?php echo !empty($av['p']) ? ' skdc-sta-photo' : ''; ?>" data-acc-av style="--skdc-h: <?php echo (int) $hue; ?>">
                <?php if (!empty($av['a'])) : ?>
                    <img src="<?php echo esc_url($av['a']); ?>" alt="Ảnh đại diện" width="104" height="104">
                <?php else : ?>
                    <?php echo esc_html(!empty($av['e']) ? $av['e'] : mb_strtoupper(mb_substr($name, 0, 1))); ?>
                <?php endif; ?>
            </span>
            <span class="skdc-holder-cam" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg></span>
            <input type="file" id="skdc-holder-file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" aria-label="Tải ảnh đại diện lên" data-acc-upload>
        </label>
        <div class="skdc-holder-who">
            <span class="skdc-holder-role"><?php echo esc_html($role); ?></span>
            <h2 data-acc-name><?php echo esc_html($name); ?></h2>
            <p class="skdc-holder-mail"><?php echo esc_html($user->user_email); ?></p>
            <p class="skdc-holder-msg" data-acc-msg role="status"></p>
        </div>
        <ul class="skdc-holder-stats">
            <li><b><?php echo esc_html(number_format_i18n($sent)); ?></b><span>Tin nhắn</span></li>
            <li><b><?php echo esc_html(wp_date('m/Y', strtotime($user->user_registered . ' UTC'))); ?></b><span>Tham gia</span></li>
        </ul>
        <div class="skdc-holder-links">
            <?php if (($talk = (string) apply_filters('skdcc_chat_page', '')) !== '' && skdcc_chat_rooms()) : ?><a class="skdc-holder-btn skdc-sta-live" href="<?php echo esc_url($talk); ?>"><i class="skdc-speck" aria-hidden="true"></i>Vào phòng chat</a><?php endif; ?>
            <?php if (current_user_can('edit_posts')) : ?><a class="skdc-holder-btn skdc-sta-glass" href="<?php echo esc_url(admin_url()); ?>">Quản trị</a><?php endif; ?>
            <a class="skdc-holder-btn skdc-sta-glass" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">Đăng xuất</a>
        </div>
    </section>

    <?php if ($notice) : ?>
        <p class="skdc-holder-notice skdc-sta-<?php echo esc_attr($notice[0]); ?>" role="status"><?php echo esc_html($notice[1]); ?></p>
    <?php endif; ?>

    <div class="skdc-holder-tabs" data-acc-tabs>
        <div class="skdc-holder-seg" role="tablist" aria-label="Cài đặt tài khoản">
            <?php foreach (array('profile' => 'Hồ sơ', 'avatar' => 'Ảnh đại diện', 'security' => 'Bảo mật') as $k => $label) : ?>
                <button type="button" role="tab" id="skdc-holder-<?php echo esc_attr($k); ?>-tab" aria-controls="skdc-holder-<?php echo esc_attr($k); ?>" aria-selected="<?php echo $k === $tab ? 'true' : 'false'; ?>"<?php echo $k === $tab ? '' : ' tabindex="-1"'; ?>><?php echo esc_html($label); ?></button>
            <?php endforeach; ?>
        </div>

        <form class="skdc-holder-card" method="post" role="tabpanel" id="skdc-holder-profile" aria-labelledby="skdc-holder-profile-tab"<?php echo $tab === 'profile' ? '' : ' hidden'; ?>>
            <h3>Thông tin cá nhân</h3>
            <?php wp_nonce_field('skdcc_account'); ?>
            <input type="hidden" name="skdcc_account" value="name">
            <label class="skdc-holder-field"><span>Tên hiển thị <small>hiện trong khung chat</small></span><input id="skdc-holder-name" name="display_name" value="<?php echo esc_attr($name); ?>" minlength="2" maxlength="40" required></label>
            <div class="skdc-holder-row">
                <label class="skdc-holder-field"><span>Tên đăng nhập</span><input id="skdc-holder-login" name="user_login" value="<?php echo esc_attr($user->user_login); ?>" disabled></label>
                <label class="skdc-holder-field"><span>Email</span><input id="skdc-holder-email" name="user_email" value="<?php echo esc_attr($user->user_email); ?>" disabled></label>
            </div>
            <button class="skdc-holder-btn">Lưu thay đổi</button>
        </form>

        <section class="skdc-holder-card" role="tabpanel" id="skdc-holder-avatar" aria-labelledby="skdc-holder-avatar-tab"<?php echo $tab === 'avatar' ? '' : ' hidden'; ?>>
            <h3>Ảnh đại diện</h3>
            <p class="skdc-holder-hint">Bấm vào ảnh tròn phía trên để tải ảnh của bạn (JPG, PNG, WebP · tối đa 2 MB), hoặc chọn biểu tượng có sẵn.</p>
            <div class="skdc-holder-opts" role="group" aria-label="Chọn ảnh đại diện">
                <button type="button" class="skdc-holder-opt skdc-sta-letter<?php echo $current === '' ? ' skdc-sta-on' : ''; ?>" data-pick="" style="--skdc-h: <?php echo (int) $hue; ?>" title="Chữ cái đầu"><?php echo esc_html(mb_strtoupper(mb_substr($name, 0, 1))); ?></button>
                <?php foreach (skdcc_avatar_teams() as $tid => $tname) : ?>
                    <button type="button" class="skdc-holder-opt<?php echo $current === 't:' . $tid ? ' skdc-sta-on' : ''; ?>" data-pick="t:<?php echo (int) $tid; ?>" title="<?php echo esc_attr($tname); ?>"><img src="<?php echo esc_url(skdcc_avatar_team_url((int) $tid)); ?>" alt="<?php echo esc_attr($tname); ?>" width="28" height="28" loading="lazy" decoding="async"></button>
                <?php endforeach; ?>
                <?php foreach (SKDCC_AVATAR_EMOJI as $e) : ?>
                    <button type="button" class="skdc-holder-opt skdc-sta-emoji<?php echo $current === 'e:' . $e ? ' skdc-sta-on' : ''; ?>" data-pick="e:<?php echo esc_attr($e); ?>"><?php echo esc_html($e); ?></button>
                <?php endforeach; ?>
            </div>
        </section>

        <form class="skdc-holder-card" method="post" role="tabpanel" id="skdc-holder-security" aria-labelledby="skdc-holder-security-tab"<?php echo $tab === 'security' ? '' : ' hidden'; ?>>
            <h3>Đổi mật khẩu</h3>
            <?php wp_nonce_field('skdcc_account'); ?>
            <input type="hidden" name="skdcc_account" value="password">
            <label class="skdc-holder-field"><span>Mật khẩu hiện tại</span><input type="password" id="skdc-holder-pass-old" name="pass_old" autocomplete="current-password" required></label>
            <div class="skdc-holder-row">
                <label class="skdc-holder-field"><span>Mật khẩu mới <small>ít nhất 8 ký tự, có chữ và số</small></span><input type="password" id="skdc-holder-pass-new" name="pass_new" autocomplete="new-password" minlength="8" required></label>
                <label class="skdc-holder-field"><span>Nhập lại</span><input type="password" id="skdc-holder-pass-again" name="pass_again" autocomplete="new-password" minlength="8" required></label>
            </div>
            <button class="skdc-holder-btn">Đổi mật khẩu</button>
        </form>
    </div>
</div>
<?php
get_footer();
