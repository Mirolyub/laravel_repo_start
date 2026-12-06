@extends('pages.errors.layout', [
    'code' => 429,
    'title' => 'Слишком много запросов',
    'description' => 'Подождите минуту и попробуйте снова.',
])