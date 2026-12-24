<?php
declare(strict_types=1);

final class LanguageController extends Controller
{
   

public function change(): void
{
    Auth::requireLogin();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->abort(405, 'Method Not Allowed');
    }

    if (!Auth::verifyCsrf($_POST['_csrf_token'] ?? null)) {
        $this->abort(419, 'Invalid security token.');
    }

    $language = (string) ($_POST['language'] ?? '');

    if (!in_array($language, ['en', 'ar'], true)) {
        $this->abort(422, 'Invalid language selection.');
    }

    $userId = Auth::id();

    if ($userId === null) {
        $this->abort(401, 'Authentication required.');
    }

    // Read the requested return URL.
    $returnUrl = (string) ($_POST['return_url'] ?? '');

    $basePath = parse_url(BASE_URL, PHP_URL_PATH) ?: '';
    $basePath = rtrim($basePath, '/');

    $returnPath = parse_url($returnUrl, PHP_URL_PATH);
    $returnQuery = parse_url($returnUrl, PHP_URL_QUERY);

    // Validate that the return path belongs to this application.
    $isValidReturnUrl =
        is_string($returnPath)
        && str_starts_with($returnPath, '/')
        && !str_starts_with($returnPath, '//')
        && !str_contains($returnPath, '\\')
        && (
            $returnPath === $basePath
            || str_starts_with($returnPath, $basePath . '/')
        );

    if ($isValidReturnUrl) {
        // Remove BASE_URL because redirect() adds it automatically.
        $relativePath = substr($returnPath, strlen($basePath));

        if ($relativePath === '') {
            $relativePath = '/';
        }

        if ($returnQuery !== null && $returnQuery !== '') {
            $relativePath .= '?' . $returnQuery;
        }
    } else {
        $relativePath = '/';
    }

    // Save the selected language.
    (new UserModel())->updatePreferredLanguage($userId, $language);

    Auth::setLanguage($language);

    // Redirect to the original page.
    $this->redirect($relativePath);
}
    

}
