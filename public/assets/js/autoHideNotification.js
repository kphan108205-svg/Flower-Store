document.addEventListener('DOMContentLoaded', function () {
    const notification = document.querySelector('.notification');
    if (!notification) return;

    setTimeout(function () {
        notification.style.transition = 'opacity 300ms ease, transform 300ms ease';
        notification.style.opacity = '0';
        notification.style.transform = 'translateY(-10px)';

        setTimeout(function () {
            notification.remove();
        }, 300);

    }, 5000);
});