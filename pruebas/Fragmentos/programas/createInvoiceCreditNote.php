<?php

// Generado por sdks/herramientas/fragmentos.mjs: el fragmento de la documentación, apuntando a Prism. No editar.
use Trevol\Trevol;

require __DIR__ . '/../../../vendor/autoload.php';

$trevol = new Trevol(getenv('TREVOL_API_KEY'), baseUrl: getenv('TREVOL_PRISM_URL'), maxRetries: 0); // tvl_test_… → $trevol->environment === 'test'

$resultado = $trevol->invoices->createInvoiceCreditNote(
    id: 'inv_3f0c1a2b3f0c1a2b3f0c1a2b3f0c1a2b',
    invoice_credit_note_input: [
        'external_id' => 'DEV-2026-000045',
        'lines' => [['line' => 1, 'quantity' => '1']],
        'description' => 'Una unidad llegó dañada',
    ],
    // idempotency_key: 'VENTA-2026-000123', // opcional: si falta, el SDK pone una y la repite en los reintentos
);
echo $resultado, PHP_EOL;
