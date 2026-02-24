<div class="chat">
    <!-- Button -->
    <button class="chat__fab" type="button" aria-label="Mở chatbot" aria-expanded="false">
        <i class="chat__fab-icon fa-solid fa-robot"></i>
    </button>

    <!-- Window -->
    <div class="chat__window" aria-hidden="true">
        <div class="chat__header">
            <div class="chat__brand">
                <div class="chat__avatar">
                    <i class="bi bi-flower1"></i>
                </div>
                <div class="chat__title-wrap">
                    <div class="chat__title">FlowerBot</div>
                    <div class="chat__status">Online • Tư vấn 24/7</div>
                </div>
            </div>

            <div class="chat__header-actions">
                <button class="chat__icon-btn chat__close" type="button" aria-label="Đóng">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        <div class="chat__body" role="log" aria-live="polite">
            <div class="chat-msg chat-msg--bot">
                <div class="chat-msg__bubble">
                    Chào bạn! Mình có thể gợi ý bó hoa theo dịp tặng, ngân sách, màu sắc.
                </div>
            </div>

            <div class="chat-msg chat-msg--user">
                <div class="chat-msg__bubble">
                    Mình cần hoa sinh nhật tầm 300k.
                </div>
            </div>
        </div>

        <div class="chat__footer">
            <form class="chat-form" autocomplete="off">
                <input class="chat-form__input form-control" type="text" placeholder="Nhập tin nhắn..." />
                <button class="chat-form__send btn btn-danger" type="submit" aria-label="Gửi">
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>
        </div>
    </div>
</div>