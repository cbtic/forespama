<?php 

foreach($reporte_ventas as $key=>$row):?>
<tr style="font-size:13px">
	<td class="text-left"><?php echo number_format($row->enero ?? 0, 2)?></td>
	<td class="text-left"><?php echo number_format($row->febrero ?? 0, 2)?></td>
	<td class="text-left"><?php echo number_format($row->marzo ?? 0, 2)?></td>
	<td class="text-left"><?php echo number_format($row->abril ?? 0, 2)?></td>
	<td class="text-left"><?php echo number_format($row->mayo ?? 0, 2)?></td>
	<td class="text-left"><?php echo number_format($row->junio ?? 0, 2)?></td>
	<td class="text-left"><?php echo number_format($row->julio ?? 0, 2)?></td>
	<td class="text-left"><?php echo number_format($row->agosto ?? 0, 2)?></td>
	<td class="text-left"><?php echo number_format($row->setiembre ?? 0, 2)?></td>
	<td class="text-left"><?php echo number_format($row->octubre ?? 0, 2)?></td>
	<td class="text-left"><?php echo number_format($row->noviembre ?? 0, 2)?></td>
	<td class="text-left"><?php echo number_format($row->diciembre ?? 0, 2)?></td>
</tr>
<?php
endforeach;
?>

