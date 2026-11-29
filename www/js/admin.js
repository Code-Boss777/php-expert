function updateCategory(id) {
    var name = $('#catName_' + id).val();
    var parentId = $('#catParent_' + id).val();
    
    $.ajax({
        type: 'POST',
        url: '/admin/updatecategory/',
        data: { id: id, name: name, parent_id: parentId },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                alert('Категория сохранена!');
            } else {
                alert('Ошибка: ' + response.message);
            }
        },
        error: function() {
            alert('Ошибка соединения с сервером');
        }
    });
}

function updateProduct() {
    var data = {
        id: $('$prodId').val(),
        name: $('$prodName').val(),
        price: $('#prodPrice').val(),
        category_id: $('#prodCategory').val(),
        status: $('#prodStatus').val(),
        description: $('#prodDesc').val()

    };
    $.ajax({
        type: 'POST',
        url: '/admin/updateProduct/',
        data: data,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                alert('Товар сохранен');
            } else {
                alert('Ошибка: ' + response.messege);
            }
        },
        error: function() {
            alert('Ошибка соединения с сервером');
        }
    });
}

function updateOrder(id) {
    var status = $('#status_' + id).val();
    var datePayment = $('#date_payment_' + id).val();
    
    $.ajax({
        type: 'POST',
        url: '/admin/updateorder/',
        data: { id: id, status: status, date_payment: datePayment },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                alert('Заказ сохранен!');
            } else {
                alert('Ошибка: ' + response.message);
            }
        },
        error: function() {
            alert('Ошибка соединения с сервером');
        }
    });
}

function showProductsInOrderAdmin(orderId) {
    var $detailsRow = $('#orderDetailsAdmin_' + orderId);
    var $contentBox = $('#orderDetailsAdminContent_' + orderId);
    
    if ($detailsRow.is(':visible')) {
        $detailsRow.hide();
        return;
    }
    
    $detailsRow.show();
    
    if ($contentBox.data('loaded')) return;
    
    $.ajax({
        type: 'POST',
        url: '/order/getdetails/',
        data: { id: orderId },
        dataType: 'json',
        success: function(data) {
            if (data.success && data.products.length > 0) {
                var html = '<table border="1" cellpadding="3" style="background:#fff;">';
                html += '<tr><th>Наименование</th><th>Кол-во</th><th>Цена</th><th>Сумма</th></tr>';
                for (var i = 0; i < data.products.length; i++) {
                    var p = data.products[i];
                    html += '<tr><td>' + p.name + '</td><td>' + p.amount + '</td><td>' + p.price + '</td><td>' + (p.price * p.amount) + '</td></tr>';
                }
                html += '</table>';
                $contentBox.html(html);
                $contentBox.data('loaded', true);
            } else {
                $contentBox.html('Товары не найдены.');
            }
        }
    });
}