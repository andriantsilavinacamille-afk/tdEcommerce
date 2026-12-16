jQuery(function ($) {
    var $quantity = $('.quantity .qty');
    var $total = $('#total');
    var price = parseFloat($total.attr('data-prix'));

    if (!$quantity.length || !$total.length || !Number.isFinite(price)) {
        return;
    }

    function currentQuantity() {
        var quantity = parseInt($quantity.val(), 10);
        if (!Number.isFinite(quantity) || quantity < 1) {
            quantity = 1;
        }
        $quantity.val(quantity);
        return quantity;
    }

    function updateTotal() {
        $total.text('Total: $' + (price * currentQuantity()).toFixed(2));
    }

    $('.plus').on('click', function () {
        $quantity.val(currentQuantity() + 1);
        updateTotal();
    });

    $('.minus').on('click', function () {
        $quantity.val(Math.max(1, currentQuantity() - 1));
        updateTotal();
    });

    $quantity.on('input change', updateTotal);
    updateTotal();
});