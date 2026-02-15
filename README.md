# Projet Forgotten Sea

## Introduction
Forgotten Sea est un site e-commerce fictif créer en groupe en tant que projet à l'Université.

Une analyse précise nous as donc été demandé, plusieurs rapports et diagrammes d'analyse nous ont étés demandés.

Les objectifs en résumer étaient : créer un site e-commerce contenant une page d'Accueil, une page de produits, ainsi que la gestion des comptes utilisateurs et des produits en base de données.

## Comment utiliser ?

Pour tester le site il y a plusieurs choses à faire avant de réussir à executer ce site. Si jamais vous n'y arrivez pas n'hésitez pas à prendre contact avec moi ou à me demander directement une démonstration via mon adresse professionnelle.

Si vous n'avez pas le temps, voici une petite vidéo :

<video width="100%" height="240" controls>
  <source src="./Vidéo_de_présentation.mp4" type="video/mp4">
</video>

Si la vidéo ne se lance pas, vous pouvez cliquer ici :
[Voir vidéo de présentation](https://github.com/IdNewaill/ForgottenSea/raw/refs/heads/main/Vid%C3%A9o_de_pr%C3%A9sentation.mp4)

### Première étape : Installer l'application

Nous avons utilisés XAMPP / un Container Docker (l'un des deux est suffisant).

Nous conseillons donc pour tester le site d'installer XAMPP via le site officiel : https://www.apachefriends.org/fr/index.html .

### Deuxième étape : Modifier la configuration

- Une fois son installation terminée, cliquer sur le boutton "Explorer" à droite à l'intérieur de l'application, cela devrait normalement ouvrir une nouvelle fenêtre.

- Dans cet explorateur de fichiers, ouvrez le dossier "php" puis cherchez le fichier php.ini

- Ouvrez ce fichier avec un éditeur de texte simple et recherchez (avec CTRL-F) l'expression "extension=intl" , et décommentez là en enlevant le ";" du début

- Enfin, sauvegardez la modification.

### Troisième étape : Déplacer le site web dans l'application

Pour faire ceci, il vous suffit de :
- Fermer l'explorateur de fichier

- Cliquer de nouveau sur explorer dans l'application XAMPP

- Attendre l'ouverture de l'ouverture de l'exploreur

- Se placer dans le dossier htdocs du nouvel explorateur

- Mettre le site web (dossier complet) à cet emplacement

### Quatrième étape : Créer la base de donnée Forgotten Sea

- Retournez sur l'application et cliquez simplement sur les boutons start à gauche de "Apache" et "MySQl".

- Attendez quelques secondes que "Stop" remplace le texte de ces deux bouttons que vous venez de cliquer.

- Ensuite, ouvrir sur un navigateur http://localhost/phpmyadmin

- Une fois que le site à charger, à gauche, appuyez sur le boutton "Nouvelle base de données"

- Entrer le nom forgotten_sea et appuyer sur "Créer"

### Cinquième étape : Faire migrer les données

- ouvrez l'application PowerShell, (si vous ne l'avez pas d'installer, vous pouvez l'installer depuis le Microsoft Store en cliquant sur le lien ici -> [Installer PowerShell](https://apps.microsoft.com/detail/9MZ1SNWT0N5D?hl=neutral&gl=FR&ocid=pdpshare))

- dans PowerShell, placez vous dans le répertoire du site, avec la commande "cd <répertoire>" mais si vous vous trouvez sur windows en compte admin, la commande sera probablement :
>  cd C:\xampp\htdocs\forgotten_sea\forgotten_sea


- Et pour enfin faire migrer les données vers MySql, écrire puis exécuter (dans PowerShell) la commande :
> C:\xampp\php\php.exe spark migrate

### Enfin ! Ouvrir le site

Accédez au site directement en cliquant ici

[Accéder à Forgotten Sea](http://localhost/forgotten_sea/forgotten_sea/public/)

ou via http://localhost/forgotten_sea/forgotten_sea/public/
