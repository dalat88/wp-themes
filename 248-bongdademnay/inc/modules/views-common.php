<?php
defined('ABSPATH') || exit;

function s214_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s214_contact_form(), 'ttl' => -1);
}
