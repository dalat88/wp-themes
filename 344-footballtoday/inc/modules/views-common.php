<?php
defined('ABSPATH') || exit;

function s218_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s218_contact_form(), 'ttl' => -1);
}
