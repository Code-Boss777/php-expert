
<h2>Товары</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Название</th>
        <th>Категория</th>
        <th>Цена</th>
        <th>Статус</th>
        <th>Действие</th>
    </th>
    {foreach $rsProducts as $item}
        <tr>
            <td>{$item['id']}</td>
            <td>{$item['name']}</td>
            <td>{$item['category_name']}</td>
            <td>{$item['price']} руб.</td>
    <td>{if $item['status'] == 1}Активен {else} Скрыт {/if}</td>
        <td>
            <a href="/admin/editproduct/?id={$item['id']}">Редактировать</a>
        </td>
    </tr>
    {/foreach}
    </table>