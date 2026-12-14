USE catalogodb;

SELECT
    r.id,
    r.nombre,
    s.nombre AS sistema,
    r.descripcion,
    r.precio,
    r.existencias
FROM refacciones r
INNER JOIN sistemas s ON r.sistema_id = s.id
ORDER BY r.id;