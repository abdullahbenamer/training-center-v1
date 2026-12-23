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

        (new UserModel())->updatePreferredLanguage($userId, $language);

        Auth::setLanguage($language);

        $this->redirect('/');
    }
}
