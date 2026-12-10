#!/usr/bin/env bash
# Fabrique les deux fichiers ZIP à téléverser dans WordPress (docs/mise-en-production.md, section 5) :
#   bcs.zip       thème       (Apparence > Thèmes > Ajouter un thème > Téléverser)
#   bcs-core.zip  extension   (Extensions > Ajouter une extension > Téléverser)
# Le contenu vient du dernier commit de la branche en cours (ou de celle donnée en argument),
# jamais des fichiers modifiés et pas encore enregistrés.
#
# Usage : tools/paquets.sh [branche] [dossier de sortie]
set -euo pipefail

racine="$(git rev-parse --show-toplevel)"
reference="${1:-HEAD}"
sortie="${2:-$racine/paquets}"
mkdir -p "$sortie"

version="$(git -C "$racine" show "$reference:plugins/bcs-core/bcs-core.php" | sed -n 's/^ \* Version: *//p' | head -n 1)"

git -C "$racine" archive --format=zip --prefix=bcs/ -o "$sortie/bcs.zip" "$reference:themes/bcs"
git -C "$racine" archive --format=zip --prefix=bcs-core/ -o "$sortie/bcs-core.zip" "$reference:plugins/bcs-core"

echo "Thème     : $sortie/bcs.zip"
echo "Extension : $sortie/bcs-core.zip (version $version)"
echo "Commit    : $(git -C "$racine" rev-parse --short "$reference")"
