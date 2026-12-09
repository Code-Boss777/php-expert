<?php
/* Smarty version 5.5.1, created on 2026-11-29 07:11:12
  from 'file:adminEditProduct.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.5.1',
  'unifunc' => 'content_6b0bc200ce80a5_27170711',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e787c9e00c9045d787f89789142041d34180ef7c' => 
    array (
      0 => 'adminEditProduct.tpl',
      1 => 1795928619,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6b0bc200ce80a5_27170711 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\myshop.local\\www\\views\\admin';
?><h2>Редактирование: <?php echo $_smarty_tpl->getValue('rsProduct')['name'];?>
</h2>

<form id="frmProduct">
    <input type="hidden" id="prodId" value="<?php echo $_smarty_tpl->getValue('rsProduct')['id'];?>
">
    
    <table border="0">
        <tr>
            <td>Название:</td>
            <td><input type="text" id="prodName" value="<?php echo $_smarty_tpl->getValue('rsProduct')['name'];?>
" size="50" /></td>
        </tr>
        <tr>
            <td>Цена:</td>
            <td><input type="text" id="prodPrice" value="<?php echo $_smarty_tpl->getValue('rsProduct')['price'];?>
" /></td>
        </tr>
        <tr>
            <td>Категория:</td>
            <td>
                <select id="prodCategory">
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('rsCategories'), 'cat');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('cat')->value) {
$foreach0DoElse = false;
?>
                        <option value="<?php echo $_smarty_tpl->getValue('cat')['id'];?>
" <?php if ($_smarty_tpl->getValue('cat')['id'] == $_smarty_tpl->getValue('rsProduct')['category_id']) {?>selected<?php }?>>
                            <?php echo $_smarty_tpl->getValue('cat')['name'];?>

                        </option>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Статус:</td>
            <td>
                <select id="prodStatus">
                    <option value="1" <?php if ($_smarty_tpl->getValue('rsProduct')['status'] == 1) {?>selected<?php }?>>Активен</option>
                <option value="0" <?php if ($_smarty_tpl->getValue('rsProduct')['status'] == 0) {?>selected<?php }?>>Скрыт</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Описание:</td>
            <td><textarea id="prodDesc" cols="60" rows="10"><?php echo $_smarty_tpl->getValue('rsProduct')['description'];?>
</textarea></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="button" value="Сохранить изменения" onclick="updateProduct();" /></td>
        </tr>
    </table>
</form>

<a href="/admin/products/">&larr; Назад к списку</a><?php }
}
