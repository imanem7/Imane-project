# Installation de MySQL et préparation de l'environnement

## 1. Environnement installé

- **Système :** Windows
- **Serveur :** MySQL Server 8.0
- **Version installée :** 8.0.46
- **Interface graphique :** MySQL Workbench
- **Compte utilisateur :** root
- **Mot de passe :** configuré pendant l'installation (non partagé).

## 2. Configuration de la connexion

- **Nom de la connexion :** Local instance MySQL80
- **Hôte :** localhost (127.0.0.1)
- **Port :** 3306
- **Service Windows :** MySQL80

## 3. Test de connexion

Commande SQL exécutée dans MySQL Workbench :

```sql
SELECT VERSION();
```

## 4. Résultat obtenu

```text
8.0.46
```

**Conclusion :** La connexion entre MySQL Workbench et MySQL Server fonctionne correctement. L'installation est réussie.