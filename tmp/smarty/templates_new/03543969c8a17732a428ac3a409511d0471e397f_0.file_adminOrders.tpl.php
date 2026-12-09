<?php
/* Smarty version 5.5.1, created on 2026-11-29 07:16:47
  from 'file:adminOrders.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.5.1',
  'unifunc' => 'content_6b0bc34fb43181_41887399',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '03543969c8a17732a428ac3a409511d0471e397f' => 
    array (
      0 => 'adminOrders.tpl',
      1 => 1795930331,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6b0bc34fb43181_41887399 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\myshop.local\\www\\views\\admin';
?><h2>Заказы</h2>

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
    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('rsOrders'), 'order');
$_smarty_tpl->getVariable('order')->iteration = 0;
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('order')->value) {
$foreach0DoElse = false;
$_smarty_tpl->getVariable('order')->iteration++;
$foreach0Backup = clone $_smarty_tpl->getVariable('order');
?>
    <tr>
        <td><?php echo $_smarty_tpl->getVariable('order')->iteration;?>
</td>
        <td>
            <a href="#" onclick="showProductsInOrderAdmin(<?php echo $_smarty_tpl->getValue('order')['id'];?>
); return false;">Показать товары</a>
        </td>
        <td><?php echo $_smarty_tpl->getValue('order')['id'];?>
</td>
        <td>
            <select id="status_<?php echo $_smarty_tpl->getValue('order')['id'];?>
">
                <option value="0" <?php if ($_smarty_tpl->getValue('order')['status'] == 0) {?>selected<?php }?>>Новый</option>
                <option value="1" <?php if ($_smarty_tpl->getValue('order')['status'] == 1) {?>selected<?php }?>>Выполнен</option>
            </select>
        </td>
        <td><?php echo $_smarty_tpl->getValue('order')['date_created'];?>
</td>
        <td>
            <input type="text" id="date_payment_<?php echo $_smarty_tpl->getValue('order')['id'];?>
" value="<?php echo $_smarty_tpl->getValue('order')['date_payment'];?>
" placeholder="ГГГГ-ММ-ДД" size="12" />
        </td>
        <td style="white-space: pre-line;">
            <b><?php echo $_smarty_tpl->getValue('order')['email'];?>
</b><br>
            <?php echo $_smarty_tpl->getValue('order')['comment'];?>

        </td>
    </tr>
    <tr id="orderDetailsAdmin_<?php echo $_smarty_tpl->getValue('order')['id'];?>
" style="display:none; background:#f0f0f0;">
        <td colspan="7">
            <div id="orderDetailsAdminContent_<?php echo $_smarty_tpl->getValue('order')['id'];?>
">Загрузка...</div>
            <input type="button" value="Сохранить заказ" onclick="updateOrder(<?php echo $_smarty_tpl->getValue('order')['id'];?>
);" />
        </td>
    </tr>
    <?php
$_smarty_tpl->setVariable('order', $foreach0Backup);
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
</table><?php }
}
