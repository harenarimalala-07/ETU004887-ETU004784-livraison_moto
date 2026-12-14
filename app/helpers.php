<?php
function h($s): string { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }

/** Nombre lisible : 120000 -> "120 000", 3.5 -> "3,5". */
function nf($v): string
{
    if (is_numeric($v)) {
        return rtrim(rtrim(number_format((float) $v, 2, ',', ' '), '0'), ',');
    }
    return h($v);
}

/**
 * Tableau HTML.
 * $cols = ['cle_sql' => 'Libellé affiché', ...]
 * $highlight = fonction(array $ligne): bool pour surligner une ligne.
 */
function table_html(array $cols, array $rows, ?callable $highlight = null): string
{
    if (!$rows) { return '<p class="vide">Aucune donnée.</p>'; }
    $o = '<table><tr>';
    foreach ($cols as $label) { $o .= '<th>' . h($label) . '</th>'; }
    $o .= '</tr>';
    foreach ($rows as $r) {
        $o .= ($highlight && $highlight($r)) ? '<tr class="top">' : '<tr>';
        foreach (array_keys($cols) as $k) { $o .= '<td>' . nf($r[$k] ?? '') . '</td>'; }
        $o .= '</tr>';
    }
    return $o . '</table>';
}
