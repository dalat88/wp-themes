<?php
defined('ABSPATH') || exit;

function s299_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s299_contact_form(), 'ttl' => -1);
}
