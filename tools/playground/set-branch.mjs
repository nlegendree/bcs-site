#!/usr/bin/env node
/**
 * Fait pointer playground/blueprint.json (et le lien d'aperçu du README) vers une branche du dépôt.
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

const previewUrl = `https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/${REPO}/${branch}/playground/blueprint.json`;
const readme = await readFile(README, 'utf8');
await writeFile(README, readme.replace(/(<!-- apercu -->\n).*?(\n<!-- \/apercu -->)/s, `$1${previewUrl}$2`));

console.log(`${changes} références mises à jour vers la branche « ${branch} ».`);
console.log(previewUrl);
