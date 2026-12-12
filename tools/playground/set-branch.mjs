#!/usr/bin/env node
/**
 * Fait pointer playground/blueprint.json (et les liens d'aperçu du README) vers une branche du dépôt,
 * puis en tire playground/apercu-visiteur.json : le même site, sans connexion à l'administration,
 * pour le montrer au club comme un internaute le verra (lien à partager), et playground/apercu-president.json :
 * le même site, connecté avec le compte de test président-test (rôle Éditeur, administration simplifiée).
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

// Aperçu « visiteur » : mêmes étapes, sans connexion (ni barre d'administration ni bouton « Modifier »).
// Ne jamais le modifier à la main : il est régénéré à chaque lancement de ce script.
const visiteur = {
	...blueprint,
	meta: {
		...blueprint.meta,
		title: `${blueprint.meta.title} (visiteur)`,
		description: `${blueprint.meta.description} Version visiteur, sans connexion : généré par tools/playground/set-branch.mjs, ne pas modifier à la main.`,
	},
	login: false,
};
await writeFile(VISITEUR, JSON.stringify(visiteur, null, '\t') + '\n');

// Aperçu « président » : mêmes étapes, connecté avec le compte de test président-test (rôle Éditeur),
// pour voir l'administration simplifiée telle que le bureau du club l'utilisera. Régénéré lui aussi.
const president = {
	...blueprint,
	meta: {
		...blueprint.meta,
		title: `${blueprint.meta.title} (président)`,
		description: `${blueprint.meta.description} Connecté avec le compte de test président-test (rôle Éditeur) : généré par tools/playground/set-branch.mjs, ne pas modifier à la main.`,
	},
	landingPage: '/wp-admin/',
	login: { username: 'president-test', password: 'president-test' },
};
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
