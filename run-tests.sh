#!/usr/bin/env bash
# Lance la verification de syntaxe puis tous les tests du Jour 1.
set -u
cd "$(dirname "$0")"

status=0

echo "### Controle de syntaxe"
for f in index.php src/*.php tests/*.php; do
    php -l "$f" >/dev/null || { echo "Erreur de syntaxe dans $f"; status=1; }
done
[ $status -eq 0 ] && echo "Syntaxe correcte."

for t in tests/test-*.php; do
    echo
    echo "### $t"
    php "$t" || status=1
done

echo
[ $status -eq 0 ] && echo "=== TOUT EST OK ===" || echo "=== ECHEC ==="
exit $status
