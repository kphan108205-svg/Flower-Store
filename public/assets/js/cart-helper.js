(() => {
    const checkAll = document.getElementById('cartCheckAll');
    const itemChecks = Array.from(document.querySelectorAll('.cart-item__checkbox'));
    const removeSelectedBtn = document.getElementById('cartRemoveSelected');
    const checkoutForm = document.getElementById('cartCheckoutForm');
    const checkoutInputs = document.getElementById('cartCheckoutInputs');
    const checkoutSummaryBtn = document.getElementById('cartCheckoutSummary');
    const selectedCountEl = document.getElementById('cartSelectedCount');
    const selectedSubtotalEl = document.getElementById('cartSelectedSubtotal');
    const selectedTotalEl = document.getElementById('cartSelectedTotal');

    const removeSelectedForm = document.getElementById('cartRemoveSelectedForm');
    const removeSelectedInputs = document.getElementById('cartRemoveSelectedInputs');

    const formatPrice = (value) => {
        return Number(value || 0).toLocaleString('vi-VN') + 'đ';
    };

    const getEnabledItems = () => {
        return itemChecks.filter((checkbox) => !checkbox.disabled);
    };

    const getCheckedItems = () => {
        return itemChecks.filter((checkbox) => !checkbox.disabled && checkbox.checked);
    };

    const updateSummary = () => {
        const enabledItems = getEnabledItems();
        const checkedItems = getCheckedItems();
        const selectedCount = checkedItems.length;

        let subtotal = 0;

        checkedItems.forEach((checkbox) => {
            subtotal += Number(checkbox.dataset.lineTotal || 0);
        });

        selectedCountEl.textContent = `${selectedCount} sản phẩm`;
        selectedSubtotalEl.textContent = formatPrice(subtotal);
        selectedTotalEl.textContent = formatPrice(subtotal);

        const hasSelection = selectedCount > 0;
        if (removeSelectedBtn) removeSelectedBtn.disabled = !hasSelection;
        if (checkoutSummaryBtn) checkoutSummaryBtn.disabled = !hasSelection;

        if (checkAll) {
            checkAll.checked = enabledItems.length > 0 && selectedCount === enabledItems.length;
            checkAll.indeterminate = selectedCount > 0 && selectedCount < enabledItems.length;
            checkAll.disabled = enabledItems.length === 0;
        }
    };

    checkAll?.addEventListener('change', () => {
        getEnabledItems().forEach((checkbox) => {
            checkbox.checked = checkAll.checked;
        });

        updateSummary();
    });

    itemChecks.forEach((checkbox) => {
        checkbox.addEventListener('change', updateSummary);
    });

    removeSelectedBtn?.addEventListener('click', () => {
        const checkedItems = getCheckedItems();

        if (checkedItems.length === 0) return;

        if (!confirm('Bạn có chắc muốn xóa các sản phẩm đã chọn khỏi giỏ hàng hay không?')) return;

        removeSelectedInputs.innerHTML = '';

        checkedItems.forEach((checkbox) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'cart_item_ids[]';
            input.value = checkbox.value;
            removeSelectedInputs.appendChild(input);
        });

        removeSelectedForm.submit();
    });

    itemChecks.forEach((checkbox) => {
        if (checkbox.disabled) {
            checkbox.checked = false;
        }
    });

    checkoutSummaryBtn?.addEventListener('click', () => {
        const checkedItems = getCheckedItems();

        if (checkedItems.length === 0) return;

        checkoutInputs.innerHTML = '';

        checkedItems.forEach((checkbox) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'cart_item_ids[]';
            input.value = checkbox.value;
            checkoutInputs.appendChild(input);
        });

        checkoutForm.submit();
    });
    
    updateSummary();
})();

(() => {
    let csrfToken = window.CART_CONFIG?.csrfToken || '';

    const formatPrice = (value) => {
        return Number(value || 0).toLocaleString('vi-VN') + 'đ';
    };

    const clamp = (v) => Math.max(1, Number.isFinite(v) ? v : 1);

    const updateSummary = () => {
        const checkedItems = Array.from(document.querySelectorAll('.cart-item__checkbox:checked'));

        let subtotal = 0;

        checkedItems.forEach((checkbox) => {
            subtotal += Number(checkbox.dataset.lineTotal || 0);
        });

        const subtotalEl = document.getElementById('cartSelectedSubtotal');
        const totalEl = document.getElementById('cartSelectedTotal');
        const countEl = document.getElementById('cartSelectedCount');

        if (subtotalEl) subtotalEl.textContent = formatPrice(subtotal);
        if (totalEl) totalEl.textContent = formatPrice(subtotal);
        if (countEl) countEl.textContent = `${checkedItems.length} sản phẩm`;
    };

    const updateQuantity = async (wrap, newQty) => {
        const item = wrap.closest('.cart-item');
        const input = wrap.querySelector('.qty__input');
        const cartItemId = item?.dataset.cartItemId || '';

        try {
            const res = await fetch('/cart/update-quantity', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                },
                body: new URLSearchParams({
                    _csrf: csrfToken,
                    cart_item_id: cartItemId,
                    quantity: newQty
                })
            });

            const text = await res.text();
            console.log('UPDATE QUANTITY RESPONSE:', text);

            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                alert('Đã có lỗi xảy ra, vui lòng thử lại sau!');
                return false;
            }

            if (data.csrf_token) {
                csrfToken = data.csrf_token;
            }

            if (!data.check) {
                alert(data.message || 'Có lỗi xảy ra');
                return false;
            }

            input.value = data.quantity;

            const lineTotalEl = item.querySelector('[data-line-total-text]');
            if (lineTotalEl) {
                lineTotalEl.textContent = 'Thành tiền: ' + formatPrice(data.line_total);
            }

            const checkbox = item.querySelector('.cart-item__checkbox');
            if (checkbox) {
                checkbox.dataset.lineTotal = data.line_total;
            }

            updateSummary();
            return true;
        } catch (err) {
            console.error(err);
            alert('Lỗi kết nối server');
            return false;
        }
    };

    document.querySelectorAll('.qty').forEach((wrap) => {
        const input = wrap.querySelector('.qty__input');
        const btnMinus = wrap.querySelector('.qty__btn--minus');
        const btnPlus = wrap.querySelector('.qty__btn--plus');

        if (!input) return;

        let lastValid = clamp(parseInt(input.value || '1', 10));

        btnMinus?.addEventListener('click', async () => {
            const newVal = clamp(parseInt(input.value || '1', 10) - 1);

            const ok = await updateQuantity(wrap, newVal);
            if (!ok) {
                input.value = lastValid;
            } else {
                lastValid = newVal;
            }
        });

        btnPlus?.addEventListener('click', async () => {
            const newVal = clamp(parseInt(input.value || '1', 10) + 1);

            const ok = await updateQuantity(wrap, newVal);
            if (!ok) {
                input.value = lastValid;
            } else {
                lastValid = newVal;
            }
        });

        input.addEventListener('input', () => {
            input.value = input.value.replace(/[^0-9]/g, '');
        });

        input.addEventListener('change', async () => {
            const newVal = clamp(parseInt(input.value || '1', 10));

            const ok = await updateQuantity(wrap, newVal);
            if (!ok) {
                input.value = lastValid;
            } else {
                lastValid = newVal;
            }
        });
    });
})();