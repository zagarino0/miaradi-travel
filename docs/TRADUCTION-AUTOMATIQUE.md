# Traduction automatique du site (LibreTranslate)

Le site public utilise `auto-translate.js` et l'API serveur `backend/public/api/translate.php`. Aucun dictionnaire de traduction JSON n'est requis. Le menu de langue est rempli depuis l'endpoint `/languages` de l'instance LibreTranslate configurée, et le choix du visiteur est mémorisé dans son navigateur.

## Configuration côté serveur

Configurer ces variables dans l'environnement PHP/Apache/PHP-FPM (recommandé) :

- `LIBRETRANSLATE_URL` : origine HTTPS de l'instance, par exemple `https://libretranslate.com` ou l'URL de votre instance LibreTranslate auto-hébergée.
- `LIBRETRANSLATE_API_KEY` : clé API fournie par le service, si l'instance l'exige. Laisser absente/vide si l'instance n'utilise pas de clé.

Ne jamais placer la clé dans JavaScript, HTML, le dépôt Git ou une réponse API. Un exemple de variables est fourni dans `backend/.env.example` ; ce fichier est un modèle, il n'est pas chargé automatiquement par PHP. Configurez ces valeurs dans l'environnement du serveur ou dans le tableau `miaradi-local-config.php` privé, par exemple avec les clés `LIBRETRANSLATE_URL` et `LIBRETRANSLATE_API_KEY`. L'endpoint refuse les URL qui ne sont pas une origine HTTPS simple et n'accepte pas d'URL fournie par le navigateur.

Ce projet lit aussi sa configuration locale via `miaradi-local-config.php` (voir `backend/src/bootstrap.php`). Si l'hébergeur ne permet pas les variables d'environnement, ajoutez les clés `LIBRETRANSLATE_URL` et `LIBRETRANSLATE_API_KEY` au tableau de configuration local non versionné, et assurez-vous que ce fichier n'est pas accessible publiquement. Ne commitez jamais ce fichier avec des secrets.

## Déploiement et limites

1. Vérifier que l'extension PHP cURL est activée.
2. Configurer l'URL et, si nécessaire, la clé API.
3. Déployer les fichiers et ouvrir une page publique. Le sélecteur affiche les langues réellement annoncées par l'instance.
4. Si la traduction ne démarre pas, vérifier les journaux PHP côté serveur et les limites du fournisseur.

La traduction se fait par lots limités, avec une limite de longueur, un timeout réseau, une validation des codes de langue et une limitation simple par session. Le navigateur garde un cache en mémoire pour réduire les appels répétés. Les champs de saisie, les textes saisis par les visiteurs, le code, les scripts, les styles et les éléments marqués `translate="no"` sont exclus.

Une instance LibreTranslate publique peut exiger une clé, limiter les requêtes ou ne pas proposer toutes les langues. « Toutes les langues » signifie toutes celles annoncées par l'instance configurée. La traduction automatique n'est pas parfaite et doit être relue pour les contenus importants. Les contenus du CRM/admin ne sont pas modifiés par ce mécanisme.

## Pages publiques intégrées

Le script est chargé dans les pages publiques HTML, la fiche détaillée des circuits et la page publique de confidentialité. Les API de devis, identifiants de circuits et données stockées ne sont pas modifiés.
