CREATE OR REPLACE FUNCTION public.sp_listar_finger_joint_proceso_paginado(p_fecha_inicio character varying, p_fecha_fin character varying, p_estado character varying, p_pagina character varying, p_limit character varying, p_ref refcursor)
 RETURNS refcursor
 LANGUAGE plpgsql
AS $function$

Declare
v_scad varchar;
v_campos varchar;
v_tabla varchar;
v_where varchar;
v_count varchar;
v_col_count varchar;

begin

	p_pagina=(p_pagina::Integer-1)*p_limit::Integer;

	v_campos=' fjp.id, fjp.codigo, to_char(fjp.fecha, ''dd-mm-yyyy'') fecha, a.denominacion almacen, u.name operador,
	p.denominacion producto_principal, fjp.cantidad cantidad_principal, fjp.observacion, fjp.estado ';

	v_tabla=' from finger_joint_procesos fjp
	left join almacenes a on fjp.id_almacen = a.id
	left join users u on fjp.id_operador = u.id
	left join productos p on fjp.id_producto_principal = p.id ';

	v_where = ' Where 1=1 ';

	-- El buscador envía las fechas como aaaa-mm-dd.
	If coalesce(p_fecha_inicio,'')<>'' Then
	 v_where:=v_where||'And fjp.fecha >= '||quote_literal(p_fecha_inicio)||'::date ';
	End If;

	If coalesce(p_fecha_fin,'')<>'' Then
	 v_where:=v_where||'And fjp.fecha <= '||quote_literal(p_fecha_fin)||'::date ';
	End If;

	If coalesce(p_estado,'')<>'' Then
	 v_where:=v_where||'And fjp.estado = '||quote_literal(p_estado)||' ';
	End If;

	EXECUTE ('SELECT count(1) '||v_tabla||v_where) INTO v_count;
	v_col_count:=' ,'||v_count||' as TotalRows ';

	If v_count::Integer > p_limit::Integer then
		v_scad:='SELECT '||v_campos||v_col_count||v_tabla||v_where||' Order By fjp.id desc LIMIT '||p_limit||' OFFSET '||p_pagina||';';
	else
		v_scad:='SELECT '||v_campos||v_col_count||v_tabla||v_where||' Order By fjp.id desc;';
	End If;

	Open p_ref For Execute(v_scad);
	Return p_ref;
End
--select sp_listar_finger_joint_proceso_paginado('2026-01-01','2026-12-31','1','1','10','ref');fetch all in ref
$function$
;
