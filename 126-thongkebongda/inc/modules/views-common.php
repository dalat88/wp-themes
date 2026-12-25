<?php
defined('ABSPATH') || exit;

function s281_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s281_contact_form(), 'ttl' => -1);
}
