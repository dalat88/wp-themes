<?php
defined('ABSPATH') || exit;

function s286_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s286_contact_form(), 'ttl' => -1);
}
