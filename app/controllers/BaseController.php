<?php
class BaseController
{
    protected function page(string $view, string $title, array $data = []): void
    {
        Flight::render($view, $data, 'body');
        Flight::render('layout', ['title' => $title]);
    }

    protected function table(string $title, array $cols, array $rows, string $filter = ''): void
    {
        $this->page('table', $title, compact('title', 'cols', 'rows', 'filter'));
    }

    protected function flash(): array
    {
        $q = Flight::request()->query;
        return ['ok' => isset($q['ok']), 'errors' => []];
    }
}
