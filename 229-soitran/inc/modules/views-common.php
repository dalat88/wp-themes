<?php
defined('ABSPATH') || exit;

function s236_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s236_contact_form(), 'ttl' => -1);
}
