<h2>Редактирование: {$rsProduct['name']}</h2>

<form id="frmProduct">
    <input type="hidden" id="prodId" value="{$rsProduct['id']}">
    
    <table border="0">
        <tr>
            <td>Название:</td>
            <td><input type="text" id="prodName" value="{$rsProduct['name']}" size="50" /></td>
        </tr>
        <tr>
            <td>Цена:</td>
            <td><input type="text" id="prodPrice" value="{$rsProduct['price']}" /></td>
        </tr>
        <tr>
            <td>Категория:</td>
            <td>
                <select id="prodCategory">
                    {foreach $rsCategories as $cat}
                        <option value="{$cat['id']}" {if $cat['id'] == $rsProduct['category_id']}selected{/if}>
                            {$cat['name']}
                        </option>
                    {/foreach}
                </select>
            </td>
        </tr>
        <tr>
            <td>Статус:</td>
            <td>
                <select id="prodStatus">
                    <option value="1" {if $rsProduct['status'] == 1}selected{/if}>Активен</option>
                <option value="0" {if $rsProduct['status'] == 0}selected{/if}>Скрыт</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Описание:</td>
            <td><textarea id="prodDesc" cols="60" rows="10">{$rsProduct['description']}</textarea></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="button" value="Сохранить изменения" onclick="updateProduct();" /></td>
        </tr>
    </table>
</form>

<a href="/admin/products/">&larr; Назад к списку</a>