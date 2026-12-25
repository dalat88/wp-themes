<?php
defined('ABSPATH') || exit;

function s217_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s217_contact_form(), 'ttl' => -1);
}
