<?php
/* API de solo lectura para el juego (opcional).
   Subila a un hosting con PHP + MySQL, importá lpf_2026_planteles_seis_clubes.sql y
   completá los datos de conexión. Usá un usuario de MySQL con permiso SOLO de lectura (SELECT).
   Después pegá la URL de este archivo en Configuración > "Sincronizar con MySQL (API)". */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');   // si querés, poné acá solo el dominio de tu juego

$HOST = 'localhost';
$DB   = 'lpf_2026';
$USER = 'usuario_solo_lectura';
$PASS = 'cambiar_esta_clave';

try {
  $pdo = new PDO("mysql:host=$HOST;dbname=$DB;charset=utf8mb4", $USER, $PASS,
                 [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
  $q = $pdo->query("SELECT c.nombre AS club, j.nombre_completo, j.posicion, j.nacionalidad,
                           j.edad_corte, j.dorsal, j.altura_m, j.peso_kg
                    FROM jugadores j JOIN clubes c ON c.id_club = j.id_club
                    ORDER BY c.nombre, (j.dorsal IS NULL), j.dorsal");
  $por = [];
  foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) {
    $club = $r['club']; unset($r['club']);
    $por[$club][] = $r;
  }
  $clubes = [];
  foreach ($por as $nombre => $jugadores) $clubes[] = ['nombre' => $nombre, 'jugadores' => $jugadores];
  echo json_encode(['clubes' => $clubes], JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['error' => 'No se pudo leer la base']);
}
