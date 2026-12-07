<?php

declare(strict_types=1);

/**
 * Petit utilitaire de test partagé : affiche OK / ECHEC et
 * termine avec un code de sortie non nul en cas d'échec.
 */
$GLOBALS['failures'] = 0;

function check(string $label, bool $condition): void
{
    if ($condition) {
        echo "[OK]    $label\n";
        return;
    }
    echo "[ECHEC] $label\n";
    $GLOBALS['failures']++;
}

/** Vérifie qu'un appel déclenche bien l'exception attendue. */
function checkThrows(string $label, callable $fn, string $exceptionClass = InvalidArgumentException::class): void
{
    try {
        $fn();
    } catch (Throwable $e) {
        check($label, $e instanceof $exceptionClass);
        return;
    }
    check($label . ' (aucune exception)', false);
}

function finish(): void
{
    echo $GLOBALS['failures'] === 0
        ? "\nTous les tests sont passes.\n"
        : "\n" . $GLOBALS['failures'] . " test(s) en echec.\n";
    exit($GLOBALS['failures'] === 0 ? 0 : 1);
}
