-- Script para migrar tickets de la tabla antigua 'ticket' a la nueva 'tickets'
-- Solo ejecutar si existe la tabla antigua 'ticket'

-- Verificar si existe la tabla antigua
SELECT COUNT(*) as tabla_existe FROM information_schema.tables 
WHERE table_schema = 'crm-gestion' AND table_name = 'ticket';

-- Si existe la tabla antigua, migrar los datos
INSERT INTO tickets (
    ticket_id, 
    titulo, 
    descripcion, 
    estado, 
    cliente_id, 
    fecha_creacion,
    admin_remark
)
SELECT 
    CONCAT('TK-', LPAD(id, 6, '0')) as ticket_id,
    COALESCE(subject, 'Sin título') as titulo,
    COALESCE(ticket, 'Sin descripción') as descripcion,
    CASE 
        WHEN status = 'Open' THEN 'nuevo'
        WHEN status = 'Closed' THEN 'cerrado'
        WHEN status = 'In Process' THEN 'en_proceso'
        ELSE 'nuevo'
    END as estado,
    COALESCE(
        (SELECT id FROM usuarios WHERE email = ticket.email_id LIMIT 1),
        1
    ) as cliente_id,
    COALESCE(posting_date, NOW()) as fecha_creacion,
    admin_remark
FROM ticket 
WHERE NOT EXISTS (
    SELECT 1 FROM tickets WHERE tickets.ticket_id = CONCAT('TK-', LPAD(ticket.id, 6, '0'))
);

-- Crear usuarios para emails que no existen en la tabla usuarios
INSERT INTO usuarios (nombre, email, password, rol)
SELECT 
    SUBSTRING_INDEX(email_id, '@', 1) as nombre,
    email_id,
    'temp123' as password,
    'cliente' as rol
FROM ticket 
WHERE email_id NOT IN (SELECT email FROM usuarios)
GROUP BY email_id;