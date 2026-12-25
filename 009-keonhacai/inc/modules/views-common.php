<?php
defined('ABSPATH') || exit;

function s222_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s222_contact_form(), 'ttl' => -1);
}
