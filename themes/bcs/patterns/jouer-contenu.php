<?php
/**
 * Title: Jouer au BCS : contenu de la page
 * Slug: bcs/jouer-contenu
 * Categories: bcs
 * Description: Contenu modifiable de la page Jouer au BCS : tarifs, horaires et salle, inscription, questions fréquentes.
 * Keywords: tarifs, adhésion, horaires, inscription, questions
 * Post Types: page
 * Block Types: core/post-content
 * Inserter: yes
 *
 * @package BCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section id="tarifs" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Saison 2026/2027', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Les tarifs', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"bcs-mesure","textColor":"accent-4","fontSize":"large"} -->
<p class="bcs-mesure has-accent-4-color has-text-color has-large-font-size"><?php esc_html_e( 'Le club est affilié à la Fédération Française de Billard : tous les adhérents sont licenciés.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:table {"hasFixedLayout":false,"className":"is-style-bcs-chiffres"} -->
<figure class="wp-block-table is-style-bcs-chiffres"><table><thead><tr><th>Formule</th><th>Adultes</th><th>15-21 ans</th><th>Moins de 15 ans</th></tr></thead><tbody><tr><th scope="row">Adhésion club</th><td>26 €</td><td>26 €</td><td>26 €</td></tr><tr><th scope="row">Licence FFB</th><td>69 €</td><td>15 €</td><td>15 €</td></tr><tr><th scope="row">Licence Découverte <em>(plus de 21 ans, jamais licencié FFB)</em></th><td>44 €</td><td>–</td><td>–</td></tr><tr><th scope="row">10 heures de billard</th><td>30 €</td><td>–</td><td>–</td></tr><tr><th scope="row">Forfait annuel illimité</th><td>252 €</td><td>108 €</td><td>58 €</td></tr></tbody></table></figure>
<!-- /wp:table -->
<!-- wp:columns {"className":"bcs-carrousel-mobile"} -->
<div class="wp-block-columns bcs-carrousel-mobile">
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Forfait annuel', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( '5 % de remise si le forfait est réglé en 3 fois maximum (déduite du dernier versement). Paiement mensuel possible, sans remise.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( '10 heures de billard', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Un crédit sans limite dans le temps. À deux joueurs, seule la moitié du temps passé est décomptée.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Matériel neuf', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tapis et billes remplacés chaque année avant le début de la saison.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","className":"is-style-section-1","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section id="horaires" class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"className":"bcs-horaires-salle","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns bcs-horaires-salle">
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Quand venir', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Horaires d\'ouverture', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"bcs-horaire","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group bcs-horaire">
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"bcs/infos","args":{"cle":"horaires_jours"}}}},"className":"is-style-bcs-etiquette"} -->
<p class="is-style-bcs-etiquette"><?php echo bcs_info( 'horaires_jours' ); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé dans bcs_info(). ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"bcs/infos","args":{"cle":"horaires_courts"}}}},"className":"is-style-bcs-grand-chiffre"} -->
<p class="is-style-bcs-grand-chiffre"><?php echo bcs_info( 'horaires_courts' ); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé dans bcs_info(). ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"bcs/infos","args":{"cle":"horaires_autres"}}}},"className":"bcs-creneaux"} -->
<p class="bcs-creneaux"><?php echo bcs_info( 'horaires_autres' ); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé dans bcs_info(). ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( bcs_url( 'agenda' ) ); ?>"><?php esc_html_e( 'Voir le calendrier des compétitions', 'bcs' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:image {"aspectRatio":"2/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"bcs-carte-photo"} -->
<figure class="wp-block-image size-full bcs-carte-photo"><img src="https://www.billard-club-sottevillais.com/wp-content/uploads/2026/01/Galet-2-1.jpg" alt="<?php esc_attr_e( 'La salle du club et ses billards, un soir d\'animation', 'bcs' ); ?>" style="aspect-ratio:2/1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'La salle', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'L\'équipement', 'bcs' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"is-style-bcs-coches"} -->
<ul class="wp-block-list is-style-bcs-coches">
<!-- wp:list-item -->
<li><?php esc_html_e( '7 billards : 2 de 3,10 m et 5 de 2,80 m', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Salle entretenue chaque jour : tapis passés à l\'aspirateur, billes nettoyées en machine', 'bcs' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php esc_html_e( 'Tapis et billes neufs à chaque saison', 'bcs' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","className":"is-style-section-4","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section id="inscription" class="wp-block-group alignfull is-style-section-4" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Adhésion', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Comment s\'inscrire', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:columns {"className":"bcs-carrousel-mobile"} -->
<div class="wp-block-columns bcs-carrousel-mobile">
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-grand-chiffre"} -->
<p class="is-style-bcs-grand-chiffre">1</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Venez essayer', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Passez au club ou écrivez-nous pour convenir d\'un moment.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-grand-chiffre"} -->
<p class="is-style-bcs-grand-chiffre">2</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Choisissez votre formule', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Adhésion, licence, carte de 10 heures ou forfait annuel : on vous conseille.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-bcs-carte"} -->
<div class="wp-block-column is-style-bcs-carte">
<!-- wp:paragraph {"className":"is-style-bcs-grand-chiffre"} -->
<p class="is-style-bcs-grand-chiffre">3</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Réglez sur place', 'bcs' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'L\'inscription se fait au club, auprès d\'un membre du bureau.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( bcs_url_contact( 'Inscription' ) ); ?>"><?php esc_html_e( 'Contacter le club', 'bcs' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"templateLock":"contentOnly","tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);margin-top:0;margin-bottom:0">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-bcs-surtitre"} -->
<p class="is-style-bcs-surtitre"><?php esc_html_e( 'Questions fréquentes', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Avant de venir', 'bcs' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"bcs-faq","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group bcs-faq">
<!-- wp:details {"showContent":true} -->
<details class="wp-block-details" open><summary><?php esc_html_e( 'Faut-il savoir jouer ?', 'bcs' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Non : le club accueille les débutants et propose une formation dès le premier niveau.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Faut-il apporter son matériel ?', 'bcs' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Non : le club peut prêter du matériel aux débutants. À terme, mieux vaut investir dans du matériel personnel, et le BCS peut vous aider à le choisir et à l\'acheter.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Peut-on venir à deux ?', 'bcs' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Bien sûr ! Et même à trois ou à quatre : le plus important, c\'est de venir.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Comment suit-on la vie du club, une fois inscrit ?', 'bcs' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Les membres ont un groupe WhatsApp interne : soirées, compétitions, changements d\'horaires, nouvelles du club, tout y est annoncé. Un membre du bureau vous y ajoute après votre inscription.', 'bcs' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
