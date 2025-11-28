-- Clasificaciones iniciales
INSERT INTO clasificaciones (id, nombre, descripcion, color_hex, text_color_hex) VALUES
    (1, 'Información', 'Defectos relacionados con información administrativa y documentación.', '#000000', '#FFFFFF'),
    (2, 'Dimensional', 'Defectos asociados a medidas y dimensiones fuera de especificación.', '#B3D9FF', '#1F2937'),
    (3, 'Maquinado', 'Defectos generados durante procesos de maquinado.', '#B3D9FF', '#1F2937'),
    (4, 'Soldadura', 'Defectos en uniones y procesos de soldadura.', '#CDDC39', '#1F2937'),
    (5, 'Estético', 'Defectos visibles que afectan la apariencia del producto.', '#FFA500', '#1F2937'),
    (6, 'Identificación', 'Defectos relacionados con identificación y conteos de piezas.', '#1E3A8A', '#FFFFFF')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), descripcion = VALUES(descripcion), color_hex = VALUES(color_hex), text_color_hex = VALUES(text_color_hex);

-- Defectos por clasificación
INSERT INTO defectos (nombre, descripcion_corta, clasificacion_id, orden) VALUES
    ('P/S/M/A', 'Planos / Soldadura / Materiales / Accesorios', 1, 1),
    ('Op/Sup/O', 'Operador / Supervisor / Otro', 1, 2),
    ('Clave de Ficha/Code', 'Clave o código incorrecto o faltante', 1, 3),

    ('D-Component', 'Dimensión fuera de especificación en componente', 2, 1),
    ('D-Ensemblable', 'Dimensión fuera de especificación en ensamble', 2, 2),

    ('M-Component', 'Defecto de maquinado en componente', 3, 1),
    ('M-Ensemblable', 'Defecto de maquinado en ensamble', 3, 2),

    ('S-Porosidad', 'Defecto de porosidad', 4, 1),
    ('S-Poro Gusano', 'Poros alargados tipo gusano', 4, 2),
    ('S-Socavado', 'Zona socavada', 4, 3),
    ('S-Cráter', 'Cráter en terminación', 4, 4),
    ('S-Salpicadura', 'Salpicadura de soldadura', 4, 5),
    ('S-Escoria', 'Escoria atrapada', 4, 6),
    ('S-Traslape', 'Traslape en cordón', 4, 7),
    ('S-Remaches', 'Remaches visibles', 4, 8),
    ('S-Falta de Soldadura', 'Cordón incompleto', 4, 9),
    ('S-Soldadura Baja', 'Cordón con altura insuficiente', 4, 10),
    ('S-Soldadura Excesiva', 'Exceso de soldadura', 4, 11),
    ('S-Zona de No Weld', 'Soldadura en zona restringida', 4, 12),
    ('S-Soldaduras Pulidas', 'Soldadura no pulida correctamente', 4, 13),
    ('S-Falta de Fusión', 'Sin fusión adecuada', 4, 14),
    ('S-Grieta', 'Grieta en cordón', 4, 15),
    ('S-Irregular', 'Cordón irregular', 4, 16),
    ('S-Golpe de Arco', 'Marcas por golpe de arco', 4, 17),

    ('E-Exceso de Pulido', 'Pulido más allá de lo requerido', 5, 1),
    ('E-Marcas de Martillo', 'Marcas visibles de martillo', 5, 2),
    ('E-Golpes', 'Golpes en la pieza', 5, 3),
    ('E-Rayones', 'Rayones o arañazos', 5, 4),
    ('E-Puntos sin Pulir', 'Áreas sin pulir', 5, 5),
    ('E-Filos', 'Filos peligrosos', 5, 6),
    ('E-Mal Corte', 'Corte defectuoso', 5, 7),

    ('I-Sin Identificar', 'Sin identificación de pieza', 6, 1),
    ('I-Mal Identificado', 'Identificación incorrecta', 6, 2),
    ('I-Falta Claves Soldador', 'Clave de soldador faltante', 6, 3),
    ('C-Incompleto', 'Conteo incompleto', 6, 4),
    ('C-Piezas de Más', 'Conteo excedente', 6, 5)
ON DUPLICATE KEY UPDATE descripcion_corta = VALUES(descripcion_corta), orden = VALUES(orden);

-- Empleados iniciales (supervisores + personal a cargo)
INSERT INTO empleados (numero, nombres, apellido_paterno, apellido_materno, fecha_ingreso, estatus, nombre_puesto)
VALUES (3001, 'CARLOS MIGUEL', 'SALAZAR', 'PEREZ', '2010-03-12', 'A', 'SUPERVISOR DE SOLDADURA')
ON DUPLICATE KEY UPDATE nombres = VALUES(nombres), apellido_paterno = VALUES(apellido_paterno), apellido_materno = VALUES(apellido_materno), nombre_puesto = VALUES(nombre_puesto), estatus = VALUES(estatus);
SET @sup_soldadura_id = (SELECT id FROM empleados WHERE numero = 3001 LIMIT 1);

INSERT INTO empleados (numero, nombres, apellido_paterno, apellido_materno, fecha_ingreso, estatus, nombre_puesto)
VALUES (3010, 'ELENA', 'CALDERON', 'SILVA', '2009-10-09', 'A', 'SUPERVISOR DE MAQUINADO')
ON DUPLICATE KEY UPDATE nombres = VALUES(nombres), apellido_paterno = VALUES(apellido_paterno), apellido_materno = VALUES(apellido_materno), nombre_puesto = VALUES(nombre_puesto), estatus = VALUES(estatus);
SET @sup_maquinado_id = (SELECT id FROM empleados WHERE numero = 3010 LIMIT 1);

INSERT INTO empleados (numero, nombres, apellido_paterno, apellido_materno, fecha_ingreso, estatus, nombre_puesto, supervisor_id)
VALUES
    (3002, 'JUANA', 'RODRIGUEZ', 'MARTINEZ', '2015-07-01', 'A', 'OPERADOR PLASMA', @sup_soldadura_id),
    (3003, 'PEDRO', 'SANCHEZ', 'GOMEZ', '2016-02-14', 'A', 'OPERADOR MAQUINADO', @sup_soldadura_id),
    (3004, 'LAURA', 'HERNANDEZ', 'RAMIREZ', '2018-09-22', 'A', 'OPERADOR ENSAMBLE', @sup_soldadura_id),
    (3005, 'MIGUEL', 'FLORES', 'CASTILLO', '2019-11-04', 'A', 'OPERADOR SOLDADURA', @sup_soldadura_id),
    (3006, 'ADRIANA', 'LOPEZ', 'SERNA', '2020-05-30', 'A', 'OPERADOR ESTETICO', @sup_soldadura_id),
    (3007, 'ROBERTO', 'GALLEGO', 'NAVARRO', '2012-12-11', 'I', 'OPERADOR ESTETICO', @sup_soldadura_id),
    (3011, 'RICARDO', 'MARTINEZ', 'QUINTERO', '2013-04-20', 'A', 'OPERADOR CNC', @sup_maquinado_id)
ON DUPLICATE KEY UPDATE nombres = VALUES(nombres), apellido_paterno = VALUES(apellido_paterno), apellido_materno = VALUES(apellido_materno), estatus = VALUES(estatus), supervisor_id = VALUES(supervisor_id), nombre_puesto = VALUES(nombre_puesto);
