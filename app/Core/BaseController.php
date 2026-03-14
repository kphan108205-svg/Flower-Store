<?php
namespace App\Core;

abstract class BaseController {
    protected function requireAdmin(string $redirect = '/'): void {
        if (!Guard::adminOnly()) $this->redirect($redirect);
    }

    protected function requireAuth(string $redirect = '/'): void {
        if (!Guard::authOnly()) $this->redirect($redirect);
    }

    protected function requireGuest(string $redirect = '/'): void {
        if (!Guard::guestOnly()) $this->redirect($redirect);
    }

    protected function verifyCsrf(string $key, ?string $token): bool {
        $verify = Csrf::verify($key, $token ?? '');

        if (!$verify['check']) {
            $_SESSION['flash_notification'] = [
                'type'    => $verify['type'],
                'message' => $verify['message']
            ];

            return false;
        }

        return true;
    }

    protected function flashAndRedirect(array $notification, string $url, string $modal = ''): void {
        if ($modal !== '') $_SESSION['open_modal'] = $modal;
        $_SESSION['flash_notification'] = $notification;
        $this->redirect($url);
    }

    protected function redirect(string $url): void {
        header("Location: {$url}");
        exit;
    }
}