<h2>Заказы</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>№</th>
        <th>Действие</th>
        <th>ID</th>
        <th>Статус</th>
        <th>Дата создания</th>
        <th>Дата оплаты</th>
        <th>Пользователь / Информация</th>
    </tr>
    {foreach $rsOrders as $order}
    <tr>
        <td>{$order@iteration}</td>
        <td>
            <a href="#" onclick="showProductsInOrderAdmin({$order['id']}); return false;">Показать товары</a>
        </td>
        <td>{$order['id']}</td>
        <td>
            <select id="status_{$order['id']}">
                <option value="0" {if $order['status'] == 0}selected{/if}>Новый</option>
                <option value="1" {if $order['status'] == 1}selected{/if}>Выполнен</option>
            </select>
        </td>
        <td>{$order['date_created']}</td>
        <td>
            <input type="text" id="date_payment_{$order['id']}" value="{$order['date_payment']}" placeholder="ГГГГ-ММ-ДД" size="12" />
        </td>
        <td style="white-space: pre-line;">
            <b>{$order['email']}</b><br>
            {$order['comment']}
        </td>
    </tr>
    <tr id="orderDetailsAdmin_{$order['id']}" style="display:none; background:#f0f0f0;">
        <td colspan="7">
            <div id="orderDetailsAdminContent_{$order['id']}">Загрузка...</div>
            <input type="button" value="Сохранить заказ" onclick="updateOrder({$order['id']});" />
        </td>
    </tr>
    {/foreach}
</table>