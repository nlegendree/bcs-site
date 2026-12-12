#!/usr/bin/env node
/**
 * Fabrique playground/instantane.zip : le site d'aperçu une fois tout installé et migré (base de données
 * et médias), pour que les liens à partager s'ouvrent en quelques secondes au lieu de plusieurs minutes.
 *
 * Le site est construit par le blueprint complet (playground/blueprint.json, toutes les étapes de migration),
 * mais avec le code et le contenu du dépôt local : thème, extension, content.xml et photos de playground/medias/.
 * Les aperçus à partager (apercu-visiteur.json, apercu-president.json, générés par set-branch.mjs) installent
 * le code de la branche, puis restaurent cet instantané au lieu de refaire l'import et les migrations.
 *
 * À relancer après toute modification du thème, de l'extension, du blueprint ou du contenu, avant le commit :
 * sinon les pages d'aperçu gardent l'ancien contenu (les compositions sont copiées dans les pages).
 *
 * Utilisation : node tools/playground/instantane.mjs
 * (Node 22 ou plus, et le réseau : WordPress, Twenty Twenty-Five, Contact Form 7, traductions.
 *  Derrière un proxy : NODE_USE_ENV_PROXY=1 node tools/playground/instantane.mjs)
 */

import { copyFile, mkdtemp, readFile, rm, stat, writeFile } from 'node:fs/promises';
import { spawnSync } from 'node:child_process';
import { tmpdir } from 'node:os';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = join(dirname(fileURLToPath(import.meta.url)), '..', '..');
const REPO = 'nlegendree/bcs-site';
const SORTIE = join(ROOT, 'playground', 'instantane.zip');

const blueprint = JSON.parse(await readFile(join(ROOT, 'playground', 'blueprint.json'), 'utf8'));

// Même site que le blueprint complet, mais construit depuis le dépôt local (monté dans Playground).
const etapes = blueprint.steps.map((step) => {
	if (step.step === 'installTheme' && step.themeData?.resource === 'git:directory') {
		return { step: 'activateTheme', themeFolderName: 'bcs' };
	}
	if (step.step === 'installPlugin' && step.pluginData?.resource === 'git:directory') {
		return { step: 'activatePlugin', pluginPath: 'bcs-core/bcs-core.php' };
	}
	if (step.step === 'importWxr' && step.file?.resource === 'url') {
		return { ...step, file: { resource: 'vfs', path: '/bcs-src/playground/content.xml' } };
	}
	const medias = `https://raw.githubusercontent.com/${REPO}/`;
	if (step.step === 'writeFile' && step.data?.resource === 'url' && step.data.url.startsWith(medias) && step.data.url.includes('/playground/medias/')) {
		return { ...step, data: { resource: 'vfs', path: `/bcs-src/playground/medias/${step.data.url.split('/playground/medias/')[1]}` } };
	}
	return step;
});

// Dernière étape : copie cohérente de la base (VACUUM INTO), médias et adresse du site de construction,
// rangés dans un ZIP écrit dans le dossier monté /bcs-instantane.
etapes.push({
	step: 'runPHP',
	progress: { caption: 'Instantané du site (base de données et médias)' },
	code: `<?php
$base = include '/wordpress/wp-content/database/db-path.php';
$copie = '/tmp/bcs-base.sqlite';
@unlink( $copie );
$pdo = new PDO( 'sqlite:' . $base );
$pdo->exec( "VACUUM INTO '" . $copie . "'" );
$origine = $pdo->query( "SELECT option_value FROM wp_options WHERE option_name = 'home'" )->fetchColumn();
$zip = new ZipArchive();
$zip->open( '/bcs-instantane/instantane.zip', ZipArchive::CREATE | ZipArchive::OVERWRITE );
$zip->addFile( $copie, 'base.sqlite' );
$zip->addFromString( 'origine.txt', (string) $origine );
$uploads = '/wordpress/wp-content/uploads';
if ( is_dir( $uploads ) ) {
	$fichiers = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $uploads, FilesystemIterator::SKIP_DOTS ) );
	foreach ( $fichiers as $f ) {
		$zip->addFile( $f->getPathname(), 'uploads/' . substr( $f->getPathname(), strlen( $uploads ) + 1 ) );
	}
}
$zip->close();`,
});

const local = { ...blueprint, login: false, steps: etapes };
const travail = await mkdtemp(join(tmpdir(), 'bcs-instantane-'));
const fichier = join(travail, 'blueprint.json');
await writeFile(fichier, JSON.stringify(local, null, '\t'));

console.log('Construction du site complet (import et migrations : quelques minutes)…');
const php = blueprint.preferredVersions?.php ?? '8.4';
const resultat = spawnSync(
	'npx',
	[
		'--yes',
		'@wp-playground/cli@latest',
		'run-blueprint',
		`--php=${php}`,
		`--blueprint=${fichier}`,
		`--mount=${ROOT}:/bcs-src`,
		`--mount=${join(ROOT, 'themes', 'bcs')}:/wordpress/wp-content/themes/bcs`,
		`--mount=${join(ROOT, 'plugins', 'bcs-core')}:/wordpress/wp-content/plugins/bcs-core`,
		`--mount=${travail}:/bcs-instantane`,
	],
	{ stdio: 'inherit' }
);

const zip = join(travail, 'instantane.zip');
const taille = await stat(zip).then((s) => s.size).catch(() => 0);
if (resultat.status !== 0 || taille === 0) {
	console.error('Échec : aucun instantané produit (voir les messages de Playground ci-dessus).');
	process.exit(1);
}
await copyFile(zip, SORTIE);
await rm(travail, { recursive: true, force: true });
console.log(`Instantané écrit : playground/instantane.zip (${(taille / 1e6).toFixed(1)} Mo).`);
