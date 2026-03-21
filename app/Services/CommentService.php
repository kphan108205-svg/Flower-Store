<?php
namespace App\Services;

use App\Core\BaseService;
use App\Models\Comment;
use App\Models\Order;

final class CommentService extends BaseService {
    private Comment $commentModel;
    private Order $orderModel;

    public function __construct() {
        parent::__construct();

        $this->commentModel = new Comment($this->pdo);
        $this->orderModel = new Order($this->pdo);
    }

    public function createComment(array $input, int $userId): array {
        $validationError = $this->validate($input, [
            'product_id' => 'required|numeric|larger:0',
            'slug'       => 'required',
            'content'    => 'required|',
        ]);

        if ($validationError) return $validationError;

        $data = $this->validatedData();

        try {
            $this->begin();

            $hasPurchased = $this->orderModel->hasUserPurchasedProduct($userId, $data['product_id']);
            if (!$hasPurchased){
                $this->rollback();
                return $this->fail('warning', 'Bạn chỉ có thể bình luận sau khi đã mua hàng!');
            }

            if ($this->commentModel->hasUserCommentedProduct($userId, $data['product_id'])) {
                $this->rollback();
                return $this->fail('warning', 'Bạn đã bình luận sản phẩm này rồi!');
            }

            $this->commentModel->create([
                'product_id' => $data['product_id'],
                'user_id'    => $userId,
                'content'    => $data['content'],
                'status'     => 'pending',
            ]);

            $this->commit();

            return $this->success('Bình luận của bạn đã được gửi, vui lòng chờ duyệt!');
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Không thể gửi bình luận lúc này, vui lòng thử lại sau!');
        }
    }

    public function updateCommentStatus(array $input, string $status): array {
        $validationError = $this->validate($input, ['id' => 'required|numeric|larger:0)']);
        if ($validationError) return $validationError;

        if (!in_array($status, ['visible', 'hidden'], true))
            return $this->fail('warning', 'Trạng thái không hợp lệ!');

        $data = $this->validatedData();

        try {
            $this->begin();
            $this->commentModel->updateStatus($data['id'], $status);
            $this->commit();

            return $this->success($status === 'visible' ? 'Đã hiển thị bình luận!' : 'Đã ẩn bình luận!');
        } catch (\Throwable $e) {
            $this->rollback();

            $this->logException($e);
            return $this->fail('danger', 'Không thể cập nhật trạng thái bình luận!');
        }
    }

    public function getVisibleCommentsByProductId(int $productId): array {
        return $this->commentModel->getVisibleCommentsByProductId($productId);
    }

    public function getCommentsForAdmin(array $filters = [], int $page = 1, int $limit = 10): array {
        $page = max(1, $page);
        $offset = ($page - 1) * $limit;

        $totalItems = $this->commentModel->countCommentsForAdmin($filters);
        $comments = $this->commentModel->getCommentsForAdmin($filters, $limit, $offset);
        return [
            'comments'     => $comments,
            'totalItems'   => $totalItems,
            'currentPage'  => $page,
            'itemsPerPage' => $limit,
        ];
    }
}