<?php
defined('ABSPATH') || exit;
$data = knlc_account_state();
$user = $data['user'];
$notice = $data['notice'];
$name = $user->display_name ?: $user->user_login;
$av = knlc_avatar((int) $user->ID);
$current = (string) get_user_meta($user->ID, 'knl_avatar', true);
$hue = abs(crc32($name)) % 360;
global $wpdb;
$sent = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . knlc_chat_table() . ' WHERE user_id = %d', $user->ID));
$role = current_user_can('edit_others_posts') ? 'Quản trị viên' : (current_user_can('edit_posts') ? 'Biên tập viên' : 'Thành viên');
wp_enqueue_script('knl-member');
get_header();
?>
<?php $tab = $data['tab']; ?>
<div class="knl-shellbox knl-userhall" data-account data-api="<?php echo esc_url(rest_url('knlc/v1/chat/avatar')); ?>" data-nonce="<?php echo esc_attr(wp_create_nonce('wp_rest')); ?>">
    <?php echo apply_filters('knlc_account_crumbs', ''); ?>

    <section class="knl-userhall-hero">
        <label class="knl-userhall-photo" title="Đổi ảnh đại diện">
            <span class="knl-userhall-av<?php echo !empty($av['e']) ? ' knl-as-emoji' : ''; ?><?php echo !empty($av['p']) ? ' knl-as-photo' : ''; ?>" data-acc-av style="--knl-h: <?php echo (int) $hue; ?>">
                <?php if (!empty($av['a'])) : ?>
                    <img src="<?php echo esc_url($av['a']); ?>" alt="Ảnh đại diện" width="104" height="104">
                <?php else : ?>
                    <?php echo esc_html(!empty($av['e']) ? $av['e'] : mb_strtoupper(mb_substr($name, 0, 1))); ?>
                <?php endif; ?>
            </span>
            <span class="knl-userhall-cam" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg></span>
            <input type="file" id="knl-userhall-file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" aria-label="Tải ảnh đại diện lên" data-acc-upload>
        </label>
        <div class="knl-userhall-who">
            <span class="knl-userhall-role"><?php echo esc_html($role); ?></span>
            <h2 data-acc-name><?php echo esc_html($name); ?></h2>
            <p class="knl-userhall-mail"><?php echo esc_html($user->user_email); ?></p>
            <p class="knl-userhall-msg" data-acc-msg role="status"></p>
        </div>
        <ul class="knl-userhall-stats">
            <li><b><?php echo esc_html(number_format_i18n($sent)); ?></b><span>Tin nhắn</span></li>
            <li><b><?php echo esc_html(wp_date('m/Y', strtotime($user->user_registered . ' UTC'))); ?></b><span>Tham gia</span></li>
        </ul>
        <div class="knl-userhall-links">
            <?php if (($talk = (string) apply_filters('knlc_chat_page', '')) !== '' && knlc_chat_rooms()) : ?><a class="knl-userhall-btn knl-as-live" href="<?php echo esc_url($talk); ?>"><i class="knl-point" aria-hidden="true"></i>Vào phòng chat</a><?php endif; ?>
            <?php if (current_user_can('edit_posts')) : ?><a class="knl-userhall-btn knl-as-glass" href="<?php echo esc_url(admin_url()); ?>">Quản trị</a><?php endif; ?>
            <a class="knl-userhall-btn knl-as-glass" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">Đăng xuất</a>
        </div>
    </section>

    <?php if ($notice) : ?>
        <p class="knl-userhall-notice knl-as-<?php echo esc_attr($notice[0]); ?>" role="status"><?php echo esc_html($notice[1]); ?></p>
    <?php endif; ?>

    <div class="knl-userhall-tabs" data-acc-tabs>
        <div class="knl-userhall-seg" role="tablist" aria-label="Cài đặt tài khoản">
            <?php foreach (array('profile' => 'Hồ sơ', 'avatar' => 'Ảnh đại diện', 'security' => 'Bảo mật') as $k => $label) : ?>
                <button type="button" role="tab" id="knl-userhall-<?php echo esc_attr($k); ?>-tab" aria-controls="knl-userhall-<?php echo esc_attr($k); ?>" aria-selected="<?php echo $k === $tab ? 'true' : 'false'; ?>"<?php echo $k === $tab ? '' : ' tabindex="-1"'; ?>><?php echo esc_html($label); ?></button>
            <?php endforeach; ?>
        </div>

        <form class="knl-userhall-card" method="post" role="tabpanel" id="knl-userhall-profile" aria-labelledby="knl-userhall-profile-tab"<?php echo $tab === 'profile' ? '' : ' hidden'; ?>>
            <h3>Thông tin cá nhân</h3>
            <?php wp_nonce_field('knlc_account'); ?>
            <input type="hidden" name="knlc_account" value="name">
            <label class="knl-userhall-field"><span>Tên hiển thị <small>hiện trong khung chat</small></span><input id="knl-userhall-name" name="display_name" value="<?php echo esc_attr($name); ?>" minlength="2" maxlength="40" required></label>
            <div class="knl-userhall-row">
                <label class="knl-userhall-field"><span>Tên đăng nhập</span><input id="knl-userhall-login" name="user_login" value="<?php echo esc_attr($user->user_login); ?>" disabled></label>
                <label class="knl-userhall-field"><span>Email</span><input id="knl-userhall-email" name="user_email" value="<?php echo esc_attr($user->user_email); ?>" disabled></label>
            </div>
            <button class="knl-userhall-btn">Lưu thay đổi</button>
        </form>

        <section class="knl-userhall-card" role="tabpanel" id="knl-userhall-avatar" aria-labelledby="knl-userhall-avatar-tab"<?php echo $tab === 'avatar' ? '' : ' hidden'; ?>>
            <h3>Ảnh đại diện</h3>
            <p class="knl-userhall-hint">Bấm vào ảnh tròn phía trên để tải ảnh của bạn (JPG, PNG, WebP · tối đa 2 MB), hoặc chọn biểu tượng có sẵn.</p>
            <div class="knl-userhall-opts" role="group" aria-label="Chọn ảnh đại diện">
                <button type="button" class="knl-userhall-opt knl-as-letter<?php echo $current === '' ? ' knl-as-on' : ''; ?>" data-pick="" style="--knl-h: <?php echo (int) $hue; ?>" title="Chữ cái đầu"><?php echo esc_html(mb_strtoupper(mb_substr($name, 0, 1))); ?></button>
                <?php foreach (knlc_avatar_teams() as $tid => $tname) : ?>
                    <button type="button" class="knl-userhall-opt<?php echo $current === 't:' . $tid ? ' knl-as-on' : ''; ?>" data-pick="t:<?php echo (int) $tid; ?>" title="<?php echo esc_attr($tname); ?>"><img src="<?php echo esc_url(knlc_avatar_team_url((int) $tid)); ?>" alt="<?php echo esc_attr($tname); ?>" width="28" height="28" loading="lazy" decoding="async"></button>
                <?php endforeach; ?>
                <?php foreach (KNLC_AVATAR_EMOJI as $e) : ?>
                    <button type="button" class="knl-userhall-opt knl-as-emoji<?php echo $current === 'e:' . $e ? ' knl-as-on' : ''; ?>" data-pick="e:<?php echo esc_attr($e); ?>"><?php echo esc_html($e); ?></button>
                <?php endforeach; ?>
            </div>
        </section>

        <form class="knl-userhall-card" method="post" role="tabpanel" id="knl-userhall-security" aria-labelledby="knl-userhall-security-tab"<?php echo $tab === 'security' ? '' : ' hidden'; ?>>
            <h3>Đổi mật khẩu</h3>
            <?php wp_nonce_field('knlc_account'); ?>
            <input type="hidden" name="knlc_account" value="password">
            <label class="knl-userhall-field"><span>Mật khẩu hiện tại</span><input type="password" id="knl-userhall-pass-old" name="pass_old" autocomplete="current-password" required></label>
            <div class="knl-userhall-row">
                <label class="knl-userhall-field"><span>Mật khẩu mới <small>ít nhất 8 ký tự, có chữ và số</small></span><input type="password" id="knl-userhall-pass-new" name="pass_new" autocomplete="new-password" minlength="8" required></label>
                <label class="knl-userhall-field"><span>Nhập lại</span><input type="password" id="knl-userhall-pass-again" name="pass_again" autocomplete="new-password" minlength="8" required></label>
            </div>
            <button class="knl-userhall-btn">Đổi mật khẩu</button>
        </form>
    </div>
</div>
<?php
get_footer();
