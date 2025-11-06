# Dashboard Grafana - Gestion des Utilisateurs

## Vue d'ensemble

Ce dashboard Grafana fournit une supervision complète de l'application de gestion des utilisateurs avec les métriques suivantes :

### Métriques Applicatives
- **Total Users** : Nombre total d'utilisateurs dans la base de données
- **HTTP Requests Rate** : Taux de requêtes HTTP par seconde, segmenté par méthode et route
- **Response Time** : Temps de réponse (percentiles 50 et 95)
- **Application Errors** : Taux d'erreurs HTTP (4xx et 5xx)

### Métriques Système
- **CPU Usage** : Utilisation CPU en pourcentage
- **Memory Usage** : Utilisation mémoire en pourcentage

### Métriques Base de Données
- **MySQL Connections** : Connexions actives vs connexions maximales
- **MySQL Query Rate** : Nombre de requêtes par seconde

## Configuration

1. Accédez à Grafana : `http://localhost:3000`
2. Connectez-vous avec admin/admin
3. Ajoutez Prometheus comme source de données : `http://prometheus:9090`
4. Importez le dashboard depuis `grafana-dashboard.json`

## Alertes Recommandées

- CPU > 80% pendant 5 minutes
- Mémoire > 85% pendant 5 minutes
- Taux d'erreur > 5% pendant 2 minutes
- Temps de réponse > 2 secondes pendant 5 minutes

## Capture d'écran

![Dashboard Grafana](dashboard-screenshot.png)

Le dashboard affiche en temps réel :
- Les métriques de performance de l'application
- L'état des ressources système
- Les statistiques de la base de données MySQL
- Les tendances d'utilisation sur la dernière heure