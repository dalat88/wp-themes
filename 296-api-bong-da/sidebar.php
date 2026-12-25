<?php
defined('ABSPATH') || exit;
?>
<aside class="s192-lateral" aria-label="Cột phụ">
    <?php
    echo s192_section('Đọc tiếp', s192_post_grid(s192_posts(5, '', 1), 's192-stories-slim'));
    dynamic_sidebar('s192-lateral');
    ?>
</aside>
