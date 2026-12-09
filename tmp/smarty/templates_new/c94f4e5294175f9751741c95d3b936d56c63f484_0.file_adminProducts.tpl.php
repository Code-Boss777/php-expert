<?php
/* Smarty version 5.5.1, created on 2026-11-29 07:11:18
  from 'file:adminProducts.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.5.1',
  'unifunc' => 'content_6b0bc2063e4e32_01787149',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c94f4e5294175f9751741c95d3b936d56c63f484' => 
    array (
      0 => 'adminProducts.tpl',
      1 => 1795929566,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6b0bc2063e4e32_01787149 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\myshop.local\\www\\views\\admin';
?>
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
    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('rsProducts'), 'item');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('item')->value) {
$foreach0DoElse = false;
?>
        <tr>
            <td><?php echo $_smarty_tpl->getValue('item')['id'];?>
</td>
            <td><?php echo $_smarty_tpl->getValue('item')['name'];?>
</td>
            <td><?php echo $_smarty_tpl->getValue('item')['category_name'];?>
</td>
            <td><?php echo $_smarty_tpl->getValue('item')['price'];?>
 руб.</td>
    <td><?php if ($_smarty_tpl->getValue('item')['status'] == 1) {?>Активен <?php } else { ?> Скрыт <?php }?></td>
        <td>
            <a href="/admin/editproduct/?id=<?php echo $_smarty_tpl->getValue('item')['id'];?>
">Редактировать</a>
        </td>
    </tr>
    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
    </table><?php }
}
