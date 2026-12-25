<?php
defined('ABSPATH') || exit;
$data = ncpc_account_state();
$user = $data['user'];
$notice = $data['notice'];
$name = $user->display_name ?: $user->user_login;
$av = ncpc_avatar((int) $user->ID);
$current = (string) get_user_meta($user->ID, 'ncp_avatar', true);
$hue = abs(crc32($name)) % 360;
global $wpdb;
$sent = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . ncpc_chat_table() . ' WHERE user_id = %d', $user->ID));
$role = current_user_can('edit_others_posts') ? 'Quản trị viên' : (current_user_can('edit_posts') ? 'Biên tập viên' : 'Thành viên');
wp_enqueue_script('ncp-member');
get_header();
?>
<?php $tab = $data['tab']; ?>
<div class="ncp-casing ncp-myself" data-account data-api="<?php echo esc_url(rest_url('ncpc/v1/chat/avatar')); ?>" data-nonce="<?php echo esc_attr(wp_create_nonce('wp_rest')); ?>">
    <?php echo apply_filters('ncpc_account_crumbs', ''); ?>

    <section class="ncp-myself-hero">
        <label class="ncp-myself-photo" title="Đổi ảnh đại diện">
            <span class="ncp-myself-av<?php echo !empty($av['e']) ? ' ncp-has-emoji' : ''; ?><?php echo !empty($av['p']) ? ' ncp-has-photo' : ''; ?>" data-acc-av style="--ncp-h: <?php echo (int) $hue; ?>">
                <?php if (!empty($av['a'])) : ?>
                    <img src="<?php echo esc_url($av['a']); ?>" alt="Ảnh đại diện" width="104" height="104">
                <?php else : ?>
                    <?php echo esc_html(!empty($av['e']) ? $av['e'] : mb_strtoupper(mb_substr($name, 0, 1))); ?>
                <?php endif; ?>
            </span>
            <span class="ncp-myself-cam" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg></span>
            <input type="file" id="ncp-myself-file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" aria-label="Tải ảnh đại diện lên" data-acc-upload>
        </label>
        <div class="ncp-myself-who">
            <span class="ncp-myself-role"><?php echo esc_html($role); ?></span>
            <h2 data-acc-name><?php echo esc_html($name); ?></h2>
            <p class="ncp-myself-mail"><?php echo esc_html($user->user_email); ?></p>
            <p class="ncp-myself-msg" data-acc-msg role="status"></p>
        </div>
        <ul class="ncp-myself-stats">
            <li><b><?php echo esc_html(number_format_i18n($sent)); ?></b><span>Tin nhắn</span></li>
            <li><b><?php echo esc_html(wp_date('m/Y', strtotime($user->user_registered . ' UTC'))); ?></b><span>Tham gia</span></li>
        </ul>
        <div class="ncp-myself-links">
            <?php if (($talk = (string) apply_filters('ncpc_chat_page', '')) !== '' && ncpc_chat_rooms()) : ?><a class="ncp-myself-btn ncp-has-live" href="<?php echo esc_url($talk); ?>"><i class="ncp-point" aria-hidden="true"></i>Vào phòng chat</a><?php endif; ?>
            <?php if (current_user_can('edit_posts')) : ?><a class="ncp-myself-btn ncp-has-glass" href="<?php echo esc_url(admin_url()); ?>">Quản trị</a><?php endif; ?>
            <a class="ncp-myself-btn ncp-has-glass" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">Đăng xuất</a>
        </div>
    </section>

    <?php if ($notice) : ?>
        <p class="ncp-myself-notice ncp-has-<?php echo esc_attr($notice[0]); ?>" role="status"><?php echo esc_html($notice[1]); ?></p>
    <?php endif; ?>

    <div class="ncp-myself-tabs" data-acc-tabs>
        <div class="ncp-myself-seg" role="tablist" aria-label="Cài đặt tài khoản">
            <?php foreach (array('profile' => 'Hồ sơ', 'avatar' => 'Ảnh đại diện', 'security' => 'Bảo mật') as $k => $label) : ?>
                <button type="button" role="tab" id="ncp-myself-<?php echo esc_attr($k); ?>-tab" aria-controls="ncp-myself-<?php echo esc_attr($k); ?>" aria-selected="<?php echo $k === $tab ? 'true' : 'false'; ?>"<?php echo $k === $tab ? '' : ' tabindex="-1"'; ?>><?php echo esc_html($label); ?></button>
            <?php endforeach; ?>
        </div>

        <form class="ncp-myself-card" method="post" role="tabpanel" id="ncp-myself-profile" aria-labelledby="ncp-myself-profile-tab"<?php echo $tab === 'profile' ? '' : ' hidden'; ?>>
            <h3>Thông tin cá nhân</h3>
            <?php wp_nonce_field('ncpc_account'); ?>
            <input type="hidden" name="ncpc_account" value="name">
            <label class="ncp-myself-field"><span>Tên hiển thị <small>hiện trong khung chat</small></span><input id="ncp-myself-name" name="display_name" value="<?php echo esc_attr($name); ?>" minlength="2" maxlength="40" required></label>
            <div class="ncp-myself-row">
                <label class="ncp-myself-field"><span>Tên đăng nhập</span><input id="ncp-myself-login" name="user_login" value="<?php echo esc_attr($user->user_login); ?>" disabled></label>
                <label class="ncp-myself-field"><span>Email</span><input id="ncp-myself-email" name="user_email" value="<?php echo esc_attr($user->user_email); ?>" disabled></label>
            </div>
            <button class="ncp-myself-btn">Lưu thay đổi</button>
        </form>

        <section class="ncp-myself-card" role="tabpanel" id="ncp-myself-avatar" aria-labelledby="ncp-myself-avatar-tab"<?php echo $tab === 'avatar' ? '' : ' hidden'; ?>>
            <h3>Ảnh đại diện</h3>
            <p class="ncp-myself-hint">Bấm vào ảnh tròn phía trên để tải ảnh của bạn (JPG, PNG, WebP · tối đa 2 MB), hoặc chọn biểu tượng có sẵn.</p>
            <div class="ncp-myself-opts" role="group" aria-label="Chọn ảnh đại diện">
                <button type="button" class="ncp-myself-opt ncp-has-letter<?php echo $current === '' ? ' ncp-has-on' : ''; ?>" data-pick="" style="--ncp-h: <?php echo (int) $hue; ?>" title="Chữ cái đầu"><?php echo esc_html(mb_strtoupper(mb_substr($name, 0, 1))); ?></button>
                <?php foreach (ncpc_avatar_teams() as $tid => $tname) : ?>
                    <button type="button" class="ncp-myself-opt<?php echo $current === 't:' . $tid ? ' ncp-has-on' : ''; ?>" data-pick="t:<?php echo (int) $tid; ?>" title="<?php echo esc_attr($tname); ?>"><img src="<?php echo esc_url(ncpc_avatar_team_url((int) $tid)); ?>" alt="<?php echo esc_attr($tname); ?>" width="28" height="28" loading="lazy" decoding="async"></button>
                <?php endforeach; ?>
                <?php foreach (NCPC_AVATAR_EMOJI as $e) : ?>
                    <button type="button" class="ncp-myself-opt ncp-has-emoji<?php echo $current === 'e:' . $e ? ' ncp-has-on' : ''; ?>" data-pick="e:<?php echo esc_attr($e); ?>"><?php echo esc_html($e); ?></button>
                <?php endforeach; ?>
            </div>
        </section>

        <form class="ncp-myself-card" method="post" role="tabpanel" id="ncp-myself-security" aria-labelledby="ncp-myself-security-tab"<?php echo $tab === 'security' ? '' : ' hidden'; ?>>
            <h3>Đổi mật khẩu</h3>
            <?php wp_nonce_field('ncpc_account'); ?>
            <input type="hidden" name="ncpc_account" value="password">
            <label class="ncp-myself-field"><span>Mật khẩu hiện tại</span><input type="password" id="ncp-myself-pass-old" name="pass_old" autocomplete="current-password" required></label>
            <div class="ncp-myself-row">
                <label class="ncp-myself-field"><span>Mật khẩu mới <small>ít nhất 8 ký tự, có chữ và số</small></span><input type="password" id="ncp-myself-pass-new" name="pass_new" autocomplete="new-password" minlength="8" required></label>
                <label class="ncp-myself-field"><span>Nhập lại</span><input type="password" id="ncp-myself-pass-again" name="pass_again" autocomplete="new-password" minlength="8" required></label>
            </div>
            <button class="ncp-myself-btn">Đổi mật khẩu</button>
        </form>
    </div>
</div>
<?php
get_footer();
