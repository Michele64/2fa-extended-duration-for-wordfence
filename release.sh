#!/usr/bin/env bash
# Release-Skript: liest die Version, prüft sie, committet, taggt, pusht und legt ein GitHub-Release mit ZIP an.
# Ändert selbst KEINE Dateien. Version vorher in README.md, <projekt>.md und Plugin-Header anheben.
# Aufruf: ./release.sh            (Release)
#         ./release.sh --dry-run  (nur prüfen und ZIP in dist/ bauen)
set -euo pipefail

SLUG="2fa-extended-duration-for-wordfence"
DRY=0
[[ "${1:-}" == "--dry-run" ]] && DRY=1

cd "$(dirname "$0")"
TOTAL=7
step() { echo "[$1/$TOTAL] $2"; }
die()  { echo "Fehler: $*" >&2; exit 1; }

command -v zip >/dev/null || die "zip fehlt (sudo apt install zip)"
command -v tar >/dev/null || die "tar fehlt"

# 1. Version lesen und vergleichen
step 1 "Version lesen und prüfen"
v_readme=$(grep -m1 '^\*\*Version:\*\*' README.md | sed -E 's/^\*\*Version:\*\*[[:space:]]*//; s/[[:space:]]+$//')
v_md=$(grep -m1 '^\*\*Version:\*\*' "$SLUG.md" | sed -E 's/^\*\*Version:\*\*[[:space:]]*//; s/[[:space:]]+$//')
v_head=$(grep -m1 -E '^ \* Version:' "$SLUG.php" | sed -E 's/^ \* Version:[[:space:]]*//; s/[[:space:]]+$//')
v_const=$(grep -m1 "define('WF2FAGM_VERSION'" "$SLUG.php" | sed -E "s/.*'WF2FAGM_VERSION', *'([^']+)'.*/\1/")
echo "      README.md: $v_readme | $SLUG.md: $v_md | Header: $v_head | Konstante: $v_const"
[[ -n "$v_readme" ]] || die "Keine Zeile '**Version:** x.y.z' in README.md"
[[ "$v_readme" == "$v_md" && "$v_readme" == "$v_head" && "$v_readme" == "$v_const" ]] || die "Versionen stimmen nicht überein"
[[ "$v_readme" =~ ^[0-9]+\.[0-9]+\.[0-9]+$ ]] || die "Version '$v_readme' ist nicht im Muster x.y.z"
VER="$v_readme"
TAG="v$VER"

# 2. Git-Zustand
step 2 "Git-Zustand prüfen"
git rev-parse --is-inside-work-tree >/dev/null 2>&1 || die "Kein Git-Repository (git init, Remote hinzufügen)"
if [[ $DRY -eq 0 ]]; then
  git remote get-url origin >/dev/null 2>&1 || die "Kein Remote 'origin' gesetzt"
  command -v gh >/dev/null || die "gh (GitHub CLI) fehlt"
  gh auth status >/dev/null 2>&1 || die "gh ist nicht angemeldet (gh auth login)"
  git rev-parse -q --verify "refs/tags/$TAG" >/dev/null && die "Tag $TAG existiert bereits"
fi

# 3. PHP-Syntax
step 3 "PHP-Syntax prüfen"
if command -v php >/dev/null; then php -l "$SLUG.php" >/dev/null && echo "      ok"; else echo "      php nicht gefunden, übersprungen"; fi

# 4. ZIP bauen (Ordner im ZIP ohne Version, Datei mit Version)
step 4 "ZIP bauen"
rm -rf dist; mkdir -p "dist/stage/$SLUG"
tar -c --exclude=.git --exclude=dist --exclude=release.sh --exclude=.gitignore --exclude=.gitattributes . | tar -x -C "dist/stage/$SLUG"
( cd dist/stage && zip -qr "../$SLUG-$VER.zip" "$SLUG" )
rm -rf dist/stage
echo "      dist/$SLUG-$VER.zip"
if [[ $DRY -eq 1 ]]; then echo "Dry-Run beendet, nichts committet."; exit 0; fi

# 5. Commit
step 5 "Commit"
git add -A
if git diff --cached --quiet; then echo "      keine Änderungen zu committen"; else git commit -q -m "Release $TAG"; echo "      committet"; fi

# 6. Tag und Push
step 6 "Tag und Push"
git tag -a "$TAG" -m "Release $TAG"
git push origin HEAD
git push origin "$TAG"

# 7. GitHub-Release
step 7 "GitHub-Release"
notes=$(grep -m1 "^- $VER:" README.md | sed -E "s/^- $VER:[[:space:]]*//" || true)
gh release create "$TAG" "dist/$SLUG-$VER.zip" --title "$VER" --notes "${notes:-Release $VER}"
echo "Fertig: $TAG"
