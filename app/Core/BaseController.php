<?php
namespace App\Core;

use JasonGrimes\Paginator;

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

    protected function getCurrentPage(): int {
        return max(1, (int)($_GET['page'] ?? 1));
    }

    protected function makePaginator(int $totalItems, int $itemsPerPage, int $currentPage, string $basePath) {
        $queryParams = $_GET;
        unset($queryParams['page']);

        $queryString = http_build_query($queryParams);

        $urlPattern = $basePath . '?page=(:num)';

        if ($queryString !== '')
            $urlPattern .= '&' . $queryString;

        return new Paginator(
            $totalItems,
            $itemsPerPage,
            $currentPage,
            $urlPattern,
        );
    }
}