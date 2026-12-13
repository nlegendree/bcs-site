#!/usr/bin/env node
/**
 * Fait pointer playground/blueprint.json (et les liens d'aperçu du README) vers une branche du dépôt,
 * puis en tire playground/apercu-visiteur.json : le même site, sans connexion à l'administration,
 * pour le montrer au club comme un internaute le verra (lien à partager), et playground/apercu-president.json :
 * le même site, connecté avec le compte de test président-test (rôle Éditeur, administration simplifiée).
 * Ces deux aperçus sont rapides : ils restaurent playground/instantane.zip (tools/playground/instantane.mjs)
 * au lieu de refaire l'import et les migrations du blueprint complet.
 *
 * Le blueprint charge le thème, l'extension, content.xml et les photos de playground/medias/ depuis GitHub : chaque branche
 * doit donc référencer sa propre branche pour que son aperçu montre son propre code.
 *
 * Utilisation : node tools/playground/set-branch.mjs <branche>
 *   (sans argument : la branche git courante)
 */

import { readFile, writeFile } from 'node:fs/promises';
import { execFileSync } from 'node:child_process';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = join(dirname(fileURLToPath(import.meta.url)), '..', '..');
const REPO = 'nlegendree/bcs-site';
const BLUEPRINT = join(ROOT, 'playground', 'blueprint.json');
const README = join(ROOT, 'README.md');
const VISITEUR = join(ROOT, 'playground', 'apercu-visiteur.json');
const PRESIDENT = join(ROOT, 'playground', 'apercu-president.json');

const branch =
	process.argv[2] ?? execFileSync('git', ['rev-parse', '--abbrev-ref', 'HEAD'], { cwd: ROOT, encoding: 'utf8' }).trim();
if (!/^[\w./-]+$/.test(branch)) {
	console.error(`Nom de branche invalide : ${branch}`);
	process.exit(1);
}

const blueprint = JSON.parse(await readFile(BLUEPRINT, 'utf8'));
let changes = 0;
for (const step of blueprint.steps) {
	for (const data of [step.themeData, step.pluginData]) {
		if (data?.resource === 'git:directory' && data.url === `https://github.com/${REPO}`) {
			data.ref = branch;
			data.refType = 'branch';
			changes++;
		}
	}
	if (step.step === 'importWxr' && step.file?.resource === 'url') {
		step.file.url = `https://raw.githubusercontent.com/${REPO}/${branch}/playground/content.xml`;
		changes++;
	}
	// Photos fournies par le club pour l'aperçu (playground/medias/).
	const prefix = `https://raw.githubusercontent.com/${REPO}/`;
	if (step.step === 'writeFile' && step.data?.resource === 'url' && step.data.url.startsWith(prefix) && step.data.url.includes('/playground/medias/')) {
		step.data.url = `${prefix}${branch}/playground/medias/${step.data.url.split('/playground/medias/')[1]}`;
		changes++;
	}
}
await writeFile(BLUEPRINT, JSON.stringify(blueprint, null, '\t') + '\n');

// Aperçus à partager : rapides. Au lieu de refaire l'import et les migrations (plusieurs minutes), ils installent
// le code de la branche (thèmes, extensions, français), puis restaurent playground/instantane.zip : la base de données
// et les médias du site complet, fabriqués par tools/playground/instantane.mjs. Les liens écrits en dur dans le contenu
// (adresse du site de construction) sont remis à l'adresse de l'aperçu.
const installation = blueprint.steps.filter(
	(step) => ['installTheme', 'installPlugin', 'setSiteLanguage'].includes(step.step)
);
const restauration = [
	{
		step: 'unzip',
		progress: { caption: 'Chargement du contenu du site' },
		zipFile: { resource: 'url', url: `https://raw.githubusercontent.com/${REPO}/${branch}/playground/instantane.zip` },
		extractToPath: '/tmp/bcs-instantane',
	},
	{
		step: 'runPHP',
		progress: { caption: 'Mise en place du contenu' },
		code: [
			"<?php $source = '/tmp/bcs-instantane';",
			"$chemin = '/wordpress/wp-content/database/db-path.php';",
			"$bases = file_exists( $chemin ) ? array( include $chemin ) : ( glob( '/wordpress/wp-content/database/{,.ht.*/}.ht.sqlite', GLOB_BRACE ) ?: array() );",
			"foreach ( $bases as $base ) { copy( $source . '/base.sqlite', $base ); }",
			"if ( is_dir( $source . '/uploads' ) ) { $fichiers = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $source . '/uploads', FilesystemIterator::SKIP_DOTS ), RecursiveIteratorIterator::SELF_FIRST ); foreach ( $fichiers as $f ) { $cible = '/wordpress/wp-content/uploads/' . substr( $f->getPathname(), strlen( $source . '/uploads/' ) ); if ( $f->isDir() ) { is_dir( $cible ) || mkdir( $cible, 0777, true ); } else { copy( $f->getPathname(), $cible ); } } }",
			"require '/wordpress/wp-load.php';",
			"$origine = untrailingslashit( trim( (string) @file_get_contents( $source . '/origine.txt' ) ) ); $ici = untrailingslashit( home_url() );",
			"if ( $origine && $origine !== $ici ) { kses_remove_filters(); foreach ( get_posts( array( 'post_type' => array_values( get_post_types() ), 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) ) as $id ) { $contenu = get_post_field( 'post_content', $id, 'raw' ); if ( str_contains( $contenu, $origine ) ) { wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => str_replace( $origine, $ici, $contenu ) ) ) ); } } }",
		].join(' '),
	},
];
const rapide = (titre, description, extra) => ({
	$schema: blueprint.$schema,
	meta: { ...blueprint.meta, title: `${blueprint.meta.title} (${titre})`, description: `${blueprint.meta.description} ${description}` },
	landingPage: blueprint.landingPage,
	preferredVersions: blueprint.preferredVersions,
	features: blueprint.features,
	login: false,
	...extra.racine,
	steps: [...installation, ...restauration, ...(extra.etapes ?? [])],
});

// Aperçu « visiteur » : sans connexion (ni barre d'administration ni bouton « Modifier »).
// Ne jamais le modifier à la main : il est régénéré à chaque lancement de ce script.
const visiteur = rapide(
	'visiteur',
	"Version visiteur, sans connexion, chargée depuis playground/instantane.zip : générée par tools/playground/set-branch.mjs, ne pas modifier à la main.",
	{}
);
await writeFile(VISITEUR, JSON.stringify(visiteur, null, '\t') + '\n');

// Aperçu « président » : connecté avec le compte de test président-test (rôle Éditeur), pour voir l'administration
// simplifiée telle que le bureau du club l'utilisera. Connexion à la fin, une fois la base du site en place.
const president = rapide(
	'président',
	"Connecté avec le compte de test président-test (rôle Éditeur), chargé depuis playground/instantane.zip : généré par tools/playground/set-branch.mjs, ne pas modifier à la main.",
	{
		racine: { landingPage: '/wp-admin/' },
		etapes: [{ step: 'login', username: 'president-test', password: 'president-test' }],
	}
);
await writeFile(PRESIDENT, JSON.stringify(president, null, '\t') + '\n');

const raw = `https://raw.githubusercontent.com/${REPO}/${branch}/playground`;
const previewUrl = `https://playground.wordpress.net/?blueprint-url=${raw}/blueprint.json`;
// mode=seamless : le site seul, sans l'interface de Playground ; storage=temp : rien n'est sauvegardé.
const visitorUrl = `https://playground.wordpress.net/?blueprint-url=${raw}/apercu-visiteur.json&mode=seamless&storage=temp`;
const presidentUrl = `https://playground.wordpress.net/?blueprint-url=${raw}/apercu-president.json`;
const readme = await readFile(README, 'utf8');
await writeFile(
	README,
	readme
		.replace(/(<!-- apercu -->\n).*?(\n<!-- \/apercu -->)/s, `$1${previewUrl}$2`)
		.replace(/(<!-- apercu-visiteur -->\n).*?(\n<!-- \/apercu-visiteur -->)/s, `$1${visitorUrl}$2`)
		.replace(/(<!-- apercu-president -->\n).*?(\n<!-- \/apercu-president -->)/s, `$1${presidentUrl}$2`)
);

console.log(`${changes} références mises à jour vers la branche « ${branch} ».`);
console.log(previewUrl);
console.log(visitorUrl);
