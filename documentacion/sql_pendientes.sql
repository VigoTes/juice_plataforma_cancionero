-- =====================================================================
-- SQL PENDIENTES — Cancionero de Juguito de Maracuyá
-- Ejecutar sobre la BD del cancionero (después de `vendor/bin/phinx migrate`)
-- y luego generar la migración diferencial con:
--     vendor/bin/phinx-migrations generate
-- Una vez generada la migración, vaciar este archivo.
-- =====================================================================


-- ---------------------------------------------------------------------
-- 1. Quitar las tablas heredadas de aynimation
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS foto_entrada;
DROP TABLE IF EXISTS entrada;
DROP TABLE IF EXISTS foto_carousel;
DROP TABLE IF EXISTS carousel;
DROP TABLE IF EXISTS seccion_hero;

DELETE FROM archivo_general WHERE tabla IN ('entrada', 'foto_entrada', 'foto_carousel', 'seccion_hero');


-- ---------------------------------------------------------------------
-- 2. Canción: una fila por canción. Letra y acordes son uno por canción;
--    las versiones solo cambian el audio.
-- ---------------------------------------------------------------------
CREATE TABLE cancion (
  codCancion INT(11) NOT NULL AUTO_INCREMENT,
  titulo VARCHAR(200) NOT NULL,
  slug VARCHAR(200) NOT NULL COMMENT 'para la URL: /cancion/canto',
  estado VARCHAR(20) NOT NULL DEFAULT 'inedita' COMMENT 'inedita | publicada (si ya salió en plataformas)',
  visible TINYINT(4) NOT NULL DEFAULT 0 COMMENT 'si aparece en la web pública',
  descripcion_corta VARCHAR(300) NULL DEFAULT NULL COMMENT 'texto del listado y de la vista previa al compartir',
  resena TEXT NULL DEFAULT NULL COMMENT 'Sobre la canción. Texto plano: ## subtítulo, - viñeta, **negrita**',
  cita TEXT NULL DEFAULT NULL COMMENT 'fragmento destacado de la letra',
  letra TEXT NULL DEFAULT NULL COMMENT 'estrofas separadas por una línea en blanco',
  acordes TEXT NULL DEFAULT NULL COMMENT 'acordes encima de la letra, en monoespaciado',
  tonalidad VARCHAR(20) NULL DEFAULT NULL,
  creditos TEXT NULL DEFAULT NULL COMMENT 'una línea por dato: Etiqueta: Valor',
  portada VARCHAR(300) NULL DEFAULT NULL COMMENT 'ruta relativa dentro de public/media/cancionero',
  portada_alt VARCHAR(500) NULL DEFAULT NULL COMMENT 'descripción de la portada para lectores de pantalla',
  fecha_lanzamiento DATE NULL DEFAULT NULL,
  orden INT(11) NOT NULL DEFAULT 0,
  fh_creacion DATETIME NULL DEFAULT NULL,
  codUsuarioCreador INT(11) NULL DEFAULT NULL,
  PRIMARY KEY (codCancion),
  UNIQUE KEY unique_cancion_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------------------
-- 3. Versiones escuchables de cada canción (demos, versión final...)
-- ---------------------------------------------------------------------
CREATE TABLE version_cancion (
  codVersion INT(11) NOT NULL AUTO_INCREMENT,
  codCancion INT(11) NOT NULL,
  nombre VARCHAR(150) NOT NULL COMMENT 'Ej: Demo voz y guitarra',
  descripcion VARCHAR(500) NULL DEFAULT NULL COMMENT 'qué cambia en esta versión',
  archivo VARCHAR(300) NOT NULL COMMENT 'ruta relativa del MP3 dentro de public/media/cancionero',
  duracion_seg INT(11) NULL DEFAULT NULL,
  fecha_grabacion DATE NULL DEFAULT NULL,
  es_principal TINYINT(4) NOT NULL DEFAULT 0 COMMENT 'la que suena al abrir la ficha',
  visible TINYINT(4) NOT NULL DEFAULT 1 COMMENT 'para ocultar un demo sin borrarlo',
  orden INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (codVersion),
  KEY idx_version_cancion (codCancion),
  CONSTRAINT fk_version_cancion FOREIGN KEY (codCancion) REFERENCES cancion (codCancion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------------------
-- 4. Enlaces a plataformas (YouTube, Spotify, Apple Music, Instagram...)
-- ---------------------------------------------------------------------
CREATE TABLE enlace_cancion (
  codEnlace INT(11) NOT NULL AUTO_INCREMENT,
  codCancion INT(11) NOT NULL,
  plataforma VARCHAR(30) NOT NULL COMMENT 'youtube | spotify | apple_music | instagram | otro',
  nombre VARCHAR(100) NULL DEFAULT NULL COMMENT 'texto del botón si es otro; si no, el de la plataforma',
  texto_accion VARCHAR(50) NULL DEFAULT NULL COMMENT 'Ej: Ver videolyric, Escuchar',
  url VARCHAR(500) NOT NULL,
  orden INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (codEnlace),
  KEY idx_enlace_cancion (codCancion),
  CONSTRAINT fk_enlace_cancion FOREIGN KEY (codCancion) REFERENCES cancion (codCancion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------------------
-- 5. Permisos: el nuevo permiso va a los roles que gestionaban entradas,
--    y se quitan los permisos de los módulos eliminados.
-- ---------------------------------------------------------------------
INSERT INTO relacion_rol_permiso (codigo_permiso, codRol)
SELECT 'cancion:gestionar', codRol FROM relacion_rol_permiso WHERE codigo_permiso = 'entrada:gestionar';

DELETE FROM relacion_rol_permiso WHERE codigo_permiso IN ('entrada:gestionar', 'carousel:gestionar', 'seccion_hero:gestionar');


-- ---------------------------------------------------------------------
-- 6. Contenido inicial: "Canto" (tomado de maracsoft.pe/canto).
--    La portada y los MP3 se suben luego desde el panel.
-- ---------------------------------------------------------------------
INSERT INTO cancion (titulo, slug, estado, visible, descripcion_corta, resena, cita, letra, tonalidad, creditos, portada, portada_alt, fecha_lanzamiento, orden, fh_creacion)
VALUES (
'Canto', 'canto', 'publicada', 0,
'Canto habla del derecho a la memoria: de recordar a quienes ya no están y de dar voz a quienes no pueden contar lo que viven.',
'Canto habla del derecho a la memoria: de recordar a quienes ya no están y de dar voz a quienes no pueden contar lo que viven.

Es un canto popular, en la tradición de la canción latinoamericana que se canta para no olvidar, en la línea de Víctor Jara y la nueva canción.

## De qué habla
- **El culto a los muertos.** El derecho a recordarlos, a encenderles velas y llevarles flores.
- **El canto como forma de existir.** Vivo y moriré cantando, y quiero seguir existiendo en el canto.
- **Dar voz a quienes no la tienen.** Los gritos desesperados que piden ser contados.
- **La denuncia.** La “tonta fuerza del sistema” que calla y luego oprime.
- **La resistencia.** Por los que han muerto gritando y por los que han muerto cantando.

## De dónde nace
La primera imagen que tuve fue la de un portavelas, de esos donde arden muchas velas a la vez, y la devoción con que mi familia cuida las figuras de santos que tenemos en casa.

No es una canción religiosa: lo que me interesa es la devoción popular, la de la gente, y el culto a los muertos. Cada vela encendida es alguien a quien alguien recuerda.

## Víctor Jara
Víctor Jara fue un cantautor chileno, una de las voces de la nueva canción latinoamericana. Cantó a los campesinos, a los obreros y a los pobres de su tierra. Tras el golpe de Estado de 1973 fue detenido y llevado al Estadio Chile, donde fue torturado y asesinado. Aun ahí siguió escribiendo: sus últimos versos empiezan con “Canto, qué mal me sales / cuando tengo que cantar espanto”.

Su historia me inspiró a escribir esta canción: la de alguien que vivió y murió cantando, y a quien quisieron callar sin lograrlo, porque su canto se sigue escuchando. Por él y por todos los que han muerto cantando, sigo cantando.

## La portada
Un caminante con poncho y guitarra sube por un camino de tierra hacia un pueblo al atardecer. Ese pueblo trata de representar a Namora, en Cajamarca, mi pueblo. Al borde del camino, unas velas y flores dejadas por la gente del pueblo para sus muertos: las velas que “tengan calma y nunca se apaguen” y las flores que “nunca marchiten”.',
'Canto, y vivo cantando
Voy a morirme cantando
Porque fue llorando que nací',
'Canto, y vivo cantando
Voy a morirme cantando
Porque fue llorando que nací
De las penas de este mundo
Toditas son penas para mí

Canto, y vivo cantando
Voy a pedirte cantando
Que tus flores nunca marchiten
Que el amor que hoy nos viste
Nunca, nunca, nunca marchite

Que las velas de tus muertos
Tengan calma y nunca se apaguen

Canto, y vivo cantando
Voy a morirme cantando
Si en el canto puedo yo existir
En las voces de este río
En su sonido quiero yo existir

Canto, y sigo cantando
Lo que esta realidad no quiere ver
Gritos, desesperados
Me piden les dé voz para
Contar lo que no pueden por la
Tonta fuerza del sistema
Que les calla y luego oprime

Canto, y vivo cantándoles
Voy a morirles cantando
Porque fue cantando que los vi
A los que han muerto gritando
Por todos ellos puedo resistir
A los que han muerto cantando
Por todos ellos debo resistir',
NULL,
'Letra y música: Juguito de Maracuyá
Género: Canto popular latinoamericano',
NULL,
'Portada de Canto: un caminante con poncho rojo y guitarra avanza por un camino de tierra hacia un pueblo andino al atardecer, junto a velas encendidas y flores.',
NULL, 1, NOW()
);

SET @codCanto = LAST_INSERT_ID();

INSERT INTO enlace_cancion (codCancion, plataforma, nombre, texto_accion, url, orden) VALUES
(@codCanto, 'youtube', NULL, 'Ver videolyric', 'https://youtu.be/Dno18s1zvZs', 1),
(@codCanto, 'spotify', NULL, 'Escuchar', 'https://open.spotify.com/intl-es/album/5vb5hMyVUhWzfJ2tmqRdGB', 2),
(@codCanto, 'apple_music', NULL, 'Escuchar', 'https://music.apple.com/pe/album/canto-single/6819073209', 3),
(@codCanto, 'instagram', NULL, 'Seguir', 'https://www.instagram.com/juguito.maracuya/', 4);


-- Forma de onda de cada versión, para dibujarla en el reproductor (picos 0-100 en JSON)
ALTER TABLE version_cancion
  ADD COLUMN onda TEXT NULL COMMENT 'forma de onda: JSON con ~200 picos de 0 a 100, se dibuja en el reproductor' AFTER duracion_seg;
