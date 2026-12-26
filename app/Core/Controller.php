<?php declare(strict_types=1);

/** Base controller for rendering views and returning HTTP responses. */
class Controller
{
    /**
     * Views that must remain standalone documents.
     *
     * These include login and print pages, plus existing legacy views
     * that currently contain their own HTML document structure.
     */
    private const STANDALONE_VIEWS = [
        'auth.login',
        'home.admin-access-test',
        'users.index',
        'users.form',
        'attendance.print',
        'certificates.print',
        'invoices.print',
        'instructor_agreements.print',
        'instructor_agreements.form',
    ];

    protected function view(string $view, array $data = []): void
    {
        
        $view = trim($view, '/');

        if (
            $view === '' ||
            str_contains($view, '..') ||
            str_contains($view, '\\')
        ) {
            throw new InvalidArgumentException('Invalid view name.');
        }

        $viewFile = APP_PATH . '/Views/'
            . str_replace('.', '/', $view)
            . '.php';

        if (!is_file($viewFile)) {
            throw new RuntimeException('View not found: ' . $viewFile);
        }

        extract($data, EXTR_SKIP);

        // Standalone pages are rendered without the application shell.
        if (in_array($view, self::STANDALONE_VIEWS, true)) {
            require $viewFile;
            return;
        }

        // Render the page content first.
        ob_start();
        require $viewFile;
        $content = (string) ob_get_clean();

        // Apply the shared application layout.
        $layoutFile = APP_PATH . '/Views/layouts/app.php';

        if (!is_file($layoutFile)) {
            throw new RuntimeException(
                'Application layout not found: ' . $layoutFile
            );
        }
        require $layoutFile;
    }

    protected function redirect(
        string $path,
        int $statusCode = 302
    ): never {
        if (!in_array($statusCode, [301, 302, 303, 307, 308], true)) {
            $statusCode = 302;
        }

        if (preg_match('/^[a-z][a-z0-9+.-]*:\/\//i', $path)) {
            throw new InvalidArgumentException(
                'External redirects are not allowed.'
            );
        }

        $location = rtrim(BASE_URL, '/')
            . '/'
            . ltrim($path, '/');

        header('Location: ' . $location, true, $statusCode);
        exit;
    }

    protected function json(
        array $payload,
        int $statusCode = 200
    ): void {
        http_response_code($statusCode);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
            | JSON_THROW_ON_ERROR
        );
    }

    protected function abort(
        int $statusCode,
        string $message = ''
    ): never {
        http_response_code($statusCode);

        echo htmlspecialchars(
            $message !== '' ? $message : (string) $statusCode,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        exit;
    }

    protected function e(mixed $value): string
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }
}
