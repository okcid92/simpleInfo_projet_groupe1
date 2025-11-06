# Application de Gestion des Utilisateurs

## Architecture

Cette application suit une architecture microservices avec :
- **Frontend** : ReactJS avec interface moderne
- **Backend** : Laravel API RESTful
- **Base de données** : MySQL
- **Conteneurisation** : Docker
- **Orchestration** : Kubernetes
- **CI/CD** : GitHub Actions
- **Monitoring** : Prometheus + Grafana

## Structure du Projet

```
├── frontend/                 # Application React
│   ├── src/
│   │   ├── components/      # Composants React
│   │   └── App.js          # Application principale
│   ├── Dockerfile          # Image Docker frontend
│   └── package.json        # Dépendances Node.js
├── backend/                 # API Laravel
│   ├── app/
│   │   ├── Http/Controllers/ # Contrôleurs API
│   │   └── Models/          # Modèles Eloquent
│   ├── database/
│   │   ├── migrations/      # Migrations DB
│   │   └── seeders/         # Données initiales
│   ├── Dockerfile          # Image Docker backend
│   └── composer.json       # Dépendances PHP
├── k8s/                    # Manifests Kubernetes
│   ├── namespace.yaml      # Namespace dédié
│   ├── mysql-deployment.yaml
│   ├── backend-deployment.yaml
│   ├── frontend-deployment.yaml
│   └── monitoring-deployment.yaml
├── .github/workflows/      # Pipeline CI/CD
│   └── ci-cd.yml          # GitHub Actions
└── dashboard/             # Configuration Grafana
    ├── grafana-dashboard.json
    └── README.md
```

## Fonctionnalités

### Authentification
- Connexion admin/utilisateur
- Gestion des sessions avec Laravel Sanctum
- Protection des routes par rôles

### Gestion des Utilisateurs (Admin)
- Création d'utilisateurs
- Liste et suppression d'utilisateurs
- Attribution des rôles (admin/user)

### Gestion des Messages (Admin)
- Publication de messages
- Affichage chronologique

### Consultation (Utilisateur)
- Visualisation des messages publiés
- Interface utilisateur simplifiée

## Déploiement Local

### Prérequis
- Docker et Docker Compose
- Kubernetes (minikube ou Docker Desktop)
- kubectl configuré

### Étapes de Déploiement

1. **Cloner le repository**
```bash
git clone <repository-url>
cd simpleinfo
```

2. **Construire les images Docker**
```bash
# Frontend
docker build -t user-management/frontend:latest ./frontend

# Backend
docker build -t user-management/backend:latest ./backend
```

3. **Déployer sur Kubernetes**
```bash
# Créer le namespace
kubectl apply -f k8s/namespace.yaml

# Déployer MySQL
kubectl apply -f k8s/mysql-deployment.yaml

# Attendre que MySQL soit prêt
kubectl wait --for=condition=ready pod -l app=mysql -n user-management --timeout=300s

# Déployer le backend
kubectl apply -f k8s/backend-deployment.yaml

# Déployer le frontend
kubectl apply -f k8s/frontend-deployment.yaml

# Déployer le monitoring
kubectl apply -f k8s/monitoring-deployment.yaml
```

4. **Vérifier le déploiement**
```bash
kubectl get pods -n user-management
kubectl get services -n user-management
```

5. **Accéder à l'application**
```bash
# Frontend
kubectl port-forward service/frontend 3000:80 -n user-management

# Grafana
kubectl port-forward service/grafana 3001:3000 -n user-management
```

## Accès aux Services

- **Application** : http://localhost:3000
- **Grafana** : http://localhost:3001 (admin/admin)
- **Prometheus** : http://localhost:9090

## Comptes par Défaut

- **Admin** : admin@example.com / password
- **Utilisateur** : user@example.com / password

## Pipeline CI/CD

Le pipeline GitHub Actions :

1. **Test** : Exécute les tests frontend et backend
2. **Build** : Construit et pousse les images Docker
3. **Deploy** : Déploie automatiquement sur Kubernetes

### Configuration Requise

Variables d'environnement GitHub :
- `KUBE_CONFIG` : Configuration kubectl encodée en base64

## Monitoring

### Métriques Collectées
- Requêtes HTTP (taux, latence, erreurs)
- Utilisation CPU/RAM
- Connexions MySQL
- Nombre d'utilisateurs

### Alertes Configurées
- CPU > 80%
- Mémoire > 85%
- Taux d'erreur > 5%
- Latence > 2s

## Sécurité

- Authentification par tokens JWT
- Validation des entrées utilisateur
- Protection CORS configurée
- Secrets Kubernetes pour les mots de passe
- Images Docker non-root

## Scalabilité

- Réplicas configurables pour frontend/backend
- Load balancing automatique
- Volumes persistants pour MySQL
- Monitoring des performances

## Maintenance

### Logs
```bash
# Logs de l'application
kubectl logs -f deployment/backend -n user-management

# Logs de la base de données
kubectl logs -f deployment/mysql -n user-management
```

### Mise à jour
```bash
# Mise à jour de l'image
kubectl set image deployment/backend backend=user-management/backend:v2.0 -n user-management
```

### Sauvegarde
```bash
# Sauvegarde MySQL
kubectl exec -it deployment/mysql -n user-management -- mysqldump -u root -p user_management > backup.sql
```

## Support

Pour toute question ou problème :
1. Vérifiez les logs des pods
2. Consultez les métriques Grafana
3. Vérifiez la connectivité réseau entre services