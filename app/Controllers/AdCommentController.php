<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\View;
use App\Services\CommentService;

final class AdCommentController extends BaseController {
    private CommentService $commentService;

    public function __construct() {
        $this->commentService = new CommentService();
        $this->requireAdmin();
    }

    public function showComments(): void {
        $filters = [
            'keyword' => trim($_GET['keyword'] ?? ''),
            'status' => trim($_GET['status'] ?? ''),
        ];

        $currentPage = $this->getCurrentPage();
        $itemsPerPage = 10;

        $result = $this->commentService->getCommentsForAdmin($filters, $currentPage, $itemsPerPage);

        $paginator = $this->makePaginator($result['totalItems'], $result['itemsPerPage'], $result['currentPage'], '/admin/comments');
        View::renderLayout(
            'pages.admin.comment',
            [
                'comments'  => $result['comments'],
                'filters'   => $filters,
                'paginator' => $paginator,
            ],
            'layouts.admin.main',
            [
                'title'           => 'Quản lý bình luận',
                'topbar-title'    => 'Bình luận',
                'topbar-subtitle' => 'Duyệt hiển thị/ ẩn bình luận',
            ],  
        );
    }

    public function show(): void {
        if (!$this->verifyCsrf('admin_comments', $_POST['_csrf'] ?? ''))
            $this->redirect('/admin/comments');

        $result = $this->commentService->updateCommentStatus($_POST, 'visible');     
        $this->flashAndRedirect($result['notification'], '/admin/comments');
    }

    public function hide(): void {
        if (!$this->verifyCsrf('admin_comments', $_POST['_csrf'] ?? ''))
            $this->redirect('/admin/comments');

        $result = $this->commentService->updateCommentStatus($_POST, 'hidden');
        $this->flashAndRedirect($result['notification'], '/admin/comments');
    }
}