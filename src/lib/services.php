<?php

function request_path() {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (!is_string($path) || $path === '') {
        return '/';
    }
    return $path;
}

function load_services() {
    static $services = null;
    if ($services !== null) {
        return $services;
    }

    $data = json_decode(file_get_contents(__DIR__ . '/../data/services.json'), true);
    $services = is_array($data['services'] ?? null) ? $data['services'] : [];
    return $services;
}

function is_public_service($service) {
    return is_array($service)
        && ($service['show'] ?? true) !== false
        && isset($service['name'])
        && is_string($service['name'])
        && $service['name'] !== '';
}

function public_services() {
    return array_values(array_filter(load_services(), 'is_public_service'));
}

function service_from_path($path) {
    if (!is_string($path) || !preg_match('#^/servicios/([^/]+)/$#', $path, $matches)) {
        return null;
    }

    $slug = rawurldecode($matches[1]);
    foreach (public_services() as $service) {
        if ($service['name'] === $slug) {
            return $service;
        }
    }

    return null;
}

function is_known_page($path) {
    return $path === '/' || $path === '/team/' || service_from_path($path) !== null;
}

function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
