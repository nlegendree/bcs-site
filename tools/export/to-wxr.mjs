#!/usr/bin/env node
/**
 * Génère playground/content.xml (format WXR 1.2, importable par WordPress)
 * à partir de l'export brut de tools/export/data/ (voir export.mjs).
 *
 * Contenu retenu :
 *   - les pages structurelles (liste STRUCTURAL_IDS ci-dessous), avec leurs IDs d'origine ;
 *   - les RESULTS_COUNT pages de résultats les plus récentes, avec leurs IDs d'origine
 *     (et leurs pages parentes si besoin, pour garder la hiérarchie) ;
 *   - les pages propres à l'aperçu (PREVIEW_PAGES), qui n'existent pas en production.
 *
 * Le contenu est le HTML affiché par le site (champ content.rendered de l'API publique).
 * Transformations, pour l'aperçu uniquement (le site de production n'est pas touché) :
 *   - les images restent sur le site d'origine : toute URL /wp-content/uploads/ du site
 *     (y compris l'ancienne adresse technique OVH) pointe vers https://www.billard-club-sottevillais.com ;
 *   - les liens internes ?page_id=N deviennent relatifs (/?page_id=N), pour naviguer dans l'aperçu ;
 *   - les pages structurelles reçoivent l'adresse (slug et page parente) de tools/export/adresses.json ;
 *   - les pages à retirer (doublons) ne sont pas importées, et les liens vers elles pointent vers leur remplaçante
 *     (et son ancre : /?page_id=75#bureau) ; en production, BCS Core redirige leurs anciennes adresses ;
 *   - un ancien article de blog (POST_IDS) est importé, pour voir le modèle des articles ;
 *   - la page d'accueil et les pages des rubriques reçoivent les compositions de contenu du thème,
 *     avec le titre et l'extrait (chapeau du bandeau) des maquettes (PREVIEW_CONTENT).
 * Aucune image n'est téléchargée ni importée.
 *
 * Utilisation : node tools/export/to-wxr.mjs
 */

import { readFile, writeFile, mkdir } from 'node:fs/promises';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = join(dirname(fileURLToPath(import.meta.url)), '..', '..');
const DATA_DIR = join(ROOT, 'tools', 'export', 'data');
const OUTPUT = join(ROOT, 'playground', 'content.xml');
const SLUGS_FILE = join(ROOT, 'tools', 'export', 'adresses.json');

const SITE = 'https://www.billard-club-sottevillais.com';
/** Adresses sous lesquelles le site actuel publie ses propres liens et images. */
const SITE_HOSTS = ['www.billard-club-sottevillais.com', 'billard-club-sottevillais.com', 'billardcf.cluster010.ovh.net'];
const RESULTS_COUNT = 30;

/** Pages structurelles du site actuel (ID d'origine : rôle). */
const STRUCTURAL_IDS = {
	12321: 'Accueil (page d\'accueil statique)',
	43: 'Compétitions',
	14916: 'Résultats sportifs (liste de la saison en cours)',
	16734: 'Résultats sportifs saison 2025/2026',
	14934: 'Informations sportives (calendriers)',
	7193: 'Archives compétition',
	35: 'Vie du club',
	15811: 'Vie du club : année 2024/2025',
	7188: 'Archives animation',
	16453: 'Vie du club : Soirée 5 Quilles 2026',
	16234: 'Vie du club : Galette des rois 2026',
	16005: 'Vie du club : Soirée Beaujolais 2025',
	15818: 'Vie du club : Une rentrée vitaminée (2025)',
	15761: 'Vie du club : Assemblée générale 2025',
	5: 'La formation au BCS (rubrique)',
	75: 'Le BCS',
	188: 'L\'histoire du club',
	195: 'L\'histoire du billard',
	3510: 'Les tarifs',
	140: 'Agenda',
	520: 'Contact',
	39: 'Pages techniques',
	213: 'Les 5 quilles',
	215: 'Les 3 bandes',
	219: 'La page de Jean Noël',
	222: 'La page de Jean Sancho',
	142: 'Plan du site',
};

/**
 * Articles de blog importés, pour voir leur modèle : un ancien mois d'agenda, le seul article qui ait un vrai texte
 * sans être publicitaire. Les autres articles du site sont d'anciennes diapositives vides (catégories Slider,
 * Les Billes), des mois d'agenda vides et quatre articles de 2014-2015 truffés de liens vers des casinos en ligne :
 * ils ne sont pas importés (leur suppression est proposée au club, voir le README).
 */
const POST_IDS = [1679];

/** Pages parentes dont tous les descendants sont des résultats sportifs. */
const RESULT_PARENTS = [43, 7193];

// Pages propres à l'aperçu : elles n'existent pas sur le site de production.
// Leurs IDs (90001 et suivants) sont loin au-dessus de ceux du site, pour ne jamais en prendre un.
// La page « Design system » affiche la composition bcs/design-system du thème : elle suit donc
// toujours l'état du thème, sans avoir à régénérer ce fichier.
const PREVIEW_PAGES = [
	{
		id: 90001,
		title: 'Design system',
		slug: 'design-system',
		template: 'page-no-title',
		content: '<!-- wp:pattern {"slug":"bcs/design-system"} /-->',
	},
];

// Contenu remplacé dans l'aperçu : la page d'accueil et les pages des rubriques reçoivent la composition
// de contenu du thème (bcs/accueil-contenu, bcs/jouer-contenu...), le titre des maquettes (affiché en grand
// dans le bandeau) et un extrait (chapeau du bandeau). En production, la même opération se fait à la main
// dans l'éditeur, le jour de la mise en ligne (voir le README) : l'ancien contenu reste en place jusque-là.
const PREVIEW_CONTENT = {
	12321: { pattern: 'bcs/accueil-contenu' },
	3510: {
		pattern: 'bcs/jouer-contenu',
		title: 'Tarifs, adhésion et horaires',
		excerpt: 'Tout ce qu\'il faut savoir pour jouer au club, que vous veniez une heure de temps en temps ou tous les jours.',
	},
	5: {
		pattern: 'bcs/formation-contenu',
		title: 'Apprendre et progresser, à tout âge',
		excerpt: 'Des séances encadrées chaque jeudi soir, du premier coup de queue au perfectionnement en compétition.',
	},
	43: {
		pattern: 'bcs/competitions-contenu',
		title: 'Toute la saison, date par date',
		excerpt: 'Équipe et tournois individuels : les dates à venir et les résultats du club.',
	},
	75: {
		pattern: 'bcs/club-contenu',
		title: 'Une association, des bénévoles, une passion',
		excerpt: 'Le Billard Club Sottevillais fait vivre le billard français à Sotteville-lès-Rouen, porté par ses membres.',
	},
	35: {
		pattern: 'bcs/vie-contenu',
		title: 'Au-delà du tapis, la convivialité',
		excerpt: 'Tournois internes, soirées à thème, randonnées : le BCS, c\'est aussi des moments partagés toute l\'année.',
	},
	142: {
		pattern: 'bcs/plan-du-site',
		title: 'Plan du site',
		excerpt: 'Toutes les rubriques du site et leurs pages, sur une seule page.',
	},
	520: {
		pattern: 'bcs/contact-contenu',
		title: 'Passez nous voir',
		excerpt: 'Le plus simple : venir au club. Sinon, un appel ou un message, et on vous répond.',
	},
};

const MONTHS = 'janvier|février|fevrier|mars|avril|mai|juin|juillet|août|aout|septembre|octobre|novembre|décembre|decembre';
const DATED = new RegExp(`\\b\\d{1,2}(er)?\\s+(${MONTHS})\\b|\\b(${MONTHS})\\s+\\d{4}\\b|\\b20\\d\\d\\b`, 'i');
const COMPETITION = /\b(R[1-5]|N[1-3]|D[1-6]|T[1-3]|F[1-4]|PL|DN|libre|bandes?|cadre|quilles|billes|équipe|equipe|national|régional|ligue|finale|coupe|championnat|tournoi)\b/i;
const INDEX_PAGE = /^(résultats sportifs|resultats sportifs|archives?|année)\b/i;

/** Entités nommées rencontrées dans les titres de WordPress (wptexturize). */
const ENTITIES = {
	nbsp: ' ', quot: '"', apos: "'", lt: '<', gt: '>',
	rsquo: '’', lsquo: '‘', rdquo: '”', ldquo: '“', laquo: '«', raquo: '»',
	ndash: '–', mdash: '—', hellip: '…', euro: '€', deg: '°',
};

const decode = (text) =>
	text
		.replace(/&#(\d+);/g, (_, code) => String.fromCodePoint(Number(code)))
		.replace(/&#x([0-9a-f]+);/gi, (_, code) => String.fromCodePoint(parseInt(code, 16)))
		.replace(/&([a-z]+);/gi, (entity, name) => ENTITIES[name] ?? entity)
		.replace(/&amp;/g, '&');

const cdata = (text) => `<![CDATA[${String(text ?? '').replaceAll(']]>', ']]]]><![CDATA[>')}]]>`;
const xml = (text) => String(text ?? '').replace(/[<>&"']/g, (c) => `&#${c.charCodeAt(0)};`);
const wpDate = (iso) => (iso ? iso.replace('T', ' ') : '0000-00-00 00:00:00');

/** Adapte le HTML au contexte de l'aperçu (voir l'en-tête du fichier). */
function adaptContent(content, retired) {
	const hosts = SITE_HOSTS.map((host) => host.replaceAll('.', '\\.')).join('|');
	return content
		.replace(new RegExp(`https?://(?:${hosts})/+wp-content/uploads/`, 'g'), `${SITE}/wp-content/uploads/`)
		.replace(new RegExp(`https?://(?:${hosts})/*(?:index\\.php)?\\?page_id=(\\d+)`, 'g'), '/?page_id=$1')
		.replace(/\/\?page_id=(\d+)(#[\w-]*)?/g, (link, id, hash) =>
			retired[id] ? `/?page_id=${retired[id].vers}${retired[id].ancre ? `#${retired[id].ancre}` : hash ?? ''}` : link,
		);
}

function isResult(page, byId) {
	const title = decode(page.title.rendered);
	if (STRUCTURAL_IDS[page.id] || INDEX_PAGE.test(title)) {
		return false;
	}
	for (let parent = page.parent; parent; parent = byId.get(parent)?.parent ?? 0) {
		if (RESULT_PARENTS.includes(parent)) {
			return true;
		}
	}
	return page.parent === 0 && DATED.test(title) && COMPETITION.test(title);
}

function previewItemXml(page, exportedAt) {
	const date = wpDate(exportedAt.slice(0, 19));
	return `
	<item>
		<title>${cdata(page.title)}</title>
		<link>${xml(`${SITE}/${page.slug}/`)}</link>
		<pubDate>${new Date(exportedAt).toUTCString()}</pubDate>
		<dc:creator>${cdata('bcs')}</dc:creator>
		<guid isPermaLink="false">${xml(`${SITE}/?page_id=${page.id}`)}</guid>
		<description></description>
		<content:encoded>${cdata(page.content)}</content:encoded>
		<excerpt:encoded>${cdata('')}</excerpt:encoded>
		<wp:post_id>${page.id}</wp:post_id>
		<wp:post_date>${cdata(date)}</wp:post_date>
		<wp:post_date_gmt>${cdata(date)}</wp:post_date_gmt>
		<wp:post_modified>${cdata(date)}</wp:post_modified>
		<wp:post_modified_gmt>${cdata(date)}</wp:post_modified_gmt>
		<wp:comment_status>${cdata('closed')}</wp:comment_status>
		<wp:ping_status>${cdata('closed')}</wp:ping_status>
		<wp:post_name>${cdata(page.slug)}</wp:post_name>
		<wp:status>${cdata('publish')}</wp:status>
		<wp:post_parent>0</wp:post_parent>
		<wp:menu_order>0</wp:menu_order>
		<wp:post_type>${cdata('page')}</wp:post_type>
		<wp:post_password>${cdata('')}</wp:post_password>
		<wp:is_sticky>0</wp:is_sticky>
		<wp:postmeta>
			<wp:meta_key>${cdata('_wp_page_template')}</wp:meta_key>
			<wp:meta_value>${cdata(page.template)}</wp:meta_value>
		</wp:postmeta>
	</item>`;
}

function itemXml(page, plan, categories = new Map()) {
	const target = plan.pages[page.id] ?? {};
	const preview = PREVIEW_CONTENT[page.id];
	const content = preview ? `<!-- wp:pattern {"slug":"${preview.pattern}"} /-->` : adaptContent(page.content.rendered, plan.retirer);
	return `
	<item>
		<title>${cdata(preview?.title ?? decode(page.title.rendered))}</title>
		<link>${xml(page.link)}</link>
		<pubDate>${new Date(page.date_gmt + 'Z').toUTCString()}</pubDate>
		<dc:creator>${cdata('bcs')}</dc:creator>
		<guid isPermaLink="false">${xml(page.guid?.rendered ?? page.link)}</guid>
		<description></description>
		<content:encoded>${cdata(content)}</content:encoded>
		<excerpt:encoded>${cdata(preview?.excerpt ?? '')}</excerpt:encoded>
		<wp:post_id>${page.id}</wp:post_id>
		<wp:post_date>${cdata(wpDate(page.date))}</wp:post_date>
		<wp:post_date_gmt>${cdata(wpDate(page.date_gmt))}</wp:post_date_gmt>
		<wp:post_modified>${cdata(wpDate(page.modified))}</wp:post_modified>
		<wp:post_modified_gmt>${cdata(wpDate(page.modified_gmt))}</wp:post_modified_gmt>
		<wp:comment_status>${cdata('closed')}</wp:comment_status>
		<wp:ping_status>${cdata('closed')}</wp:ping_status>
		<wp:post_name>${cdata(target.slug ?? decodeURIComponent(page.slug))}</wp:post_name>
		<wp:status>${cdata('publish')}</wp:status>
		<wp:post_parent>${target.parent ?? page.parent ?? 0}</wp:post_parent>
		<wp:menu_order>${page.menu_order ?? 0}</wp:menu_order>
		<wp:post_type>${cdata(page.type)}</wp:post_type>
		<wp:post_password>${cdata('')}</wp:post_password>
		<wp:is_sticky>0</wp:is_sticky>${(page.categories ?? [])
			.map((id) => categories.get(id))
			.filter(Boolean)
			.map((cat) => `\n\t\t<category domain="category" nicename="${xml(cat.slug)}">${cdata(decode(cat.name))}</category>`)
			.join('')}
	</item>`;
}

async function main() {
	const pages = JSON.parse(await readFile(join(DATA_DIR, 'pages.json'), 'utf8'));
	const summary = JSON.parse(await readFile(join(DATA_DIR, 'summary.json'), 'utf8'));
	const allPosts = JSON.parse(await readFile(join(DATA_DIR, 'posts.json'), 'utf8'));
	const categories = new Map(JSON.parse(await readFile(join(DATA_DIR, 'categories.json'), 'utf8')).map((cat) => [cat.id, cat]));
	const posts = POST_IDS.map((id) => allPosts.find((post) => post.id === id));
	if (posts.some((post) => !post)) {
		throw new Error(`Articles absents de l'export : ${POST_IDS.filter((id, i) => !posts[i]).join(', ')}`);
	}
	const postCategories = [...new Set(posts.flatMap((post) => post.categories))].map((id) => categories.get(id)).filter(Boolean);
	const byId = new Map(pages.map((page) => [page.id, page]));
	const plan = JSON.parse(await readFile(SLUGS_FILE, 'utf8'));
	const parentOf = (page) => plan.pages[page.id]?.parent ?? page.parent;

	const missing = Object.keys(STRUCTURAL_IDS).filter((id) => !byId.has(Number(id)));
	if (missing.length) {
		throw new Error(`Pages structurelles absentes de l'export : ${missing.join(', ')}`);
	}

	const results = pages
		.filter((page) => isResult(page, byId))
		.sort((a, b) => b.date.localeCompare(a.date) || b.id - a.id);
	const latest = results.slice(0, RESULTS_COUNT);

	const selected = new Map();
	for (const id of Object.keys(STRUCTURAL_IDS)) {
		selected.set(Number(id), byId.get(Number(id)));
	}
	for (const page of latest) {
		selected.set(page.id, page);
	}
	// Ajoute les pages parentes manquantes, pour que la hiérarchie reste valide.
	for (const page of [...selected.values()]) {
		for (let parent = parentOf(page); parent && !selected.has(parent); parent = byId.get(parent)?.parent ?? 0) {
			if (byId.has(parent)) {
				selected.set(parent, byId.get(parent));
			}
		}
	}

	// Les parents avant les enfants, puis par ID, pour une sortie stable.
	const depth = (page) => (parentOf(page) && selected.has(parentOf(page)) ? 1 + depth(selected.get(parentOf(page))) : 0);
	const items = [...selected.values()].sort((a, b) => depth(a) - depth(b) || a.id - b.id);

	const wxr = `<?xml version="1.0" encoding="UTF-8" ?>
<!-- Contenu de l'aperçu Playground, généré par tools/export/to-wxr.mjs. Ne pas modifier à la main. -->
<!-- Source : ${SITE}/ , export du ${summary.exported_at} -->
<rss version="2.0"
	xmlns:excerpt="http://wordpress.org/export/1.2/excerpt/"
	xmlns:content="http://purl.org/rss/1.0/modules/content/"
	xmlns:wfw="http://wellformedweb.org/CommentAPI/"
	xmlns:dc="http://purl.org/dc/elements/1.1/"
	xmlns:wp="http://wordpress.org/export/1.2/"
>
<channel>
	<title>Billard Club Sottevillais</title>
	<link>${SITE}</link>
	<description>Contenu du site actuel pour l'aperçu de la refonte</description>
	<pubDate>${new Date(summary.exported_at).toUTCString()}</pubDate>
	<language>fr-FR</language>
	<wp:wxr_version>1.2</wp:wxr_version>
	<wp:base_site_url>${SITE}</wp:base_site_url>
	<wp:base_blog_url>${SITE}</wp:base_blog_url>
	<wp:author>
		<wp:author_id>1</wp:author_id>
		<wp:author_login>${cdata('bcs')}</wp:author_login>
		<wp:author_email>${cdata('')}</wp:author_email>
		<wp:author_display_name>${cdata('Billard Club Sottevillais')}</wp:author_display_name>
		<wp:author_first_name>${cdata('')}</wp:author_first_name>
		<wp:author_last_name>${cdata('')}</wp:author_last_name>
	</wp:author>
${postCategories
	.map((cat) => `\t<wp:category><wp:term_id>${cat.id}</wp:term_id><wp:category_nicename>${cdata(cat.slug)}</wp:category_nicename><wp:category_parent>${cdata('')}</wp:category_parent><wp:cat_name>${cdata(decode(cat.name))}</wp:cat_name></wp:category>`)
	.join('\n')}
${items.filter((page) => !plan.retirer[page.id]).map((page) => itemXml(page, plan)).join('\n')}
${posts.map((post) => itemXml(post, plan, categories)).join('\n')}
${PREVIEW_PAGES.map((page) => previewItemXml(page, summary.exported_at)).join('\n')}
</channel>
</rss>
`;

	await mkdir(dirname(OUTPUT), { recursive: true });
	await writeFile(OUTPUT, wxr);

	console.log(`${OUTPUT}`);
	console.log(`  ${Object.keys(STRUCTURAL_IDS).length} pages structurelles`);
	console.log(`  ${latest.length} pages de résultats (sur ${results.length} repérées), du ${latest.at(-1)?.date.slice(0, 10)} au ${latest[0]?.date.slice(0, 10)}`);
	console.log(`  ${posts.length} articles de blog`);
	console.log(`  ${PREVIEW_PAGES.length} page(s) propre(s) à l'aperçu : ${PREVIEW_PAGES.map((page) => `/${page.slug}/`).join(', ')}`);
	console.log(`  ${items.length + PREVIEW_PAGES.length} pages au total`);
}

main().catch((error) => {
	console.error('Échec de la génération :', error.message);
	process.exit(1);
});
