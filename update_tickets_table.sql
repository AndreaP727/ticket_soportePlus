-- Agregar campos faltantes a la tabla tickets para compatibilidad
ALTER TABLE `tickets` ADD COLUMN `admin_remark` longtext DEFAULT NULL;