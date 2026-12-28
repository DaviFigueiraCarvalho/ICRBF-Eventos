<?php
// Job (a cada 20 min): reconfere no Mercado Pago tudo que ainda não está pago, caso o webhook não tenha chegado.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/lib.php';

$conn = db();
$linhas = $conn->query("SELECT codigo, nome, mp_order_id FROM Confraternizacao_Virada_26_27 WHERE status <> 'pago' AND mp_order_id IS NOT NULL")->fetchAll();
foreach ($linhas as $l) {
    try { $r = sincronizarPagamento($conn, $l['mp_order_id']); }
    catch (Exception $e) { $r = 'ERRO ' . $e->getMessage(); }
    echo date('d/m H:i') . " {$l['codigo']} {$l['nome']}: $r\n";
}
