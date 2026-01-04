# Rore Framework

Un micro-framework PHP moderne utilisant les attributs PHP 8+.

## Installation

### Option 1 : Avec Docker (recommandé)

1. **Installer Docker** (si ce n'est pas déjà fait) :
```bash
sudo apt install docker.io docker-compose-plugin
sudo systemctl start docker
sudo usermod -aG docker $USER
# Déconnexion/reconnexion nécessaire pour appliquer les droits
```

2. **Construire et lancer les tests** :
```bash
make build
make test
```

### Option 2 : Installation locale

1. **Installer Composer** :
```bash
sudo apt install composer
```

2. **Installer les dépendances** :
```bash
composer install
```

## Lancer les tests

### Avec Docker (recommandé)

```bash
# Tous les tests
make test

# Tests avec couverture
make test-coverage

# Test spécifique par nom
make test-filter FILTER=testRouteCreation

# Test d'un fichier spécifique
make test-file FILE=tests/Http/RouterTest.php

# Autres commandes utiles
make help          # Affiche toutes les commandes
make shell         # Ouvre un shell dans le container
make install       # Installe les dépendances
make clean         # Nettoie les fichiers temporaires
```

### Sans Docker

```bash
# Tous les tests
composer test
# ou
./vendor/bin/phpunit

# Tests avec couverture de code
composer test-coverage

# Tests spécifiques
./vendor/bin/phpunit tests/Http
./vendor/bin/phpunit tests/Console
./vendor/bin/phpunit tests/Http/RouterTest.php
./vendor/bin/phpunit --filter testRouteCreation
```

## Structure des tests

```
tests/
├── AbstractModuleTest.php      # Tests pour AbstractModule
├── Console/
│   ├── CommandTest.php        # Tests pour l'attribut Command
│   └── TerminalTest.php       # Tests pour Terminal (CLI)
└── Http/
    ├── RouteTest.php          # Tests pour l'attribut Route
    ├── RouterTest.php         # Tests pour Router (HTTP)
    └── TemplateTest.php       # Tests pour Template
```

## Ce qui est testé

### HTTP
- ✅ Création et configuration des routes
- ✅ Enregistrement des modules avec contrôleurs
- ✅ Matching des URLs avec paramètres dynamiques
- ✅ Génération d'URLs depuis les noms de routes
- ✅ Gestion des erreurs 404
- ✅ Moteur de templates avec variables

### Console
- ✅ Création et configuration des commandes
- ✅ Enregistrement des modules avec commandes
- ✅ Exécution des commandes avec arguments
- ✅ Gestion des commandes inexistantes

## Utilisation

### Créer un module HTTP

```php
use Rore\AbstractModule;
use Rore\Http\AbstractController;
use Rore\Http\Route;

class AppController extends AbstractController
{
    #[Route(name: 'home', method: 'GET', path: '/')]
    public function index(): string
    {
        return 'Hello World!';
    }
    
    #[Route(name: 'user.show', method: 'GET', path: '/users/{id}')]
    public function show(string $id): string
    {
        return "User: $id";
    }
}

class AppModule extends AbstractModule
{
    public function getControllers(): array
    {
        return [AppController::class];
    }
    
    public function getCommands(): array
    {
        return [];
    }
}

// Dans public/index.php
$router = Router::fromGlobals();
$router->registerModule(new AppModule());
$router->run();
```

### Créer un module Console

```php
use Rore\Console\AbstractCommand;
use Rore\Console\Command;

class AppCommand extends AbstractCommand
{
    #[Command(name: 'app:greet', description: 'Greet someone', handler: 'greet')]
    public function greet(string $name = 'World'): void
    {
        echo "Hello, $name!\n";
    }
}

class AppModule extends AbstractModule
{
    public function getControllers(): array
    {
        return [];
    }
    
    public function getCommands(): array
    {
        return [AppCommand::class];
    }
}

// Dans bin/console.php
$terminal = Terminal::fromGlobals();
$terminal->registerModule(new AppModule());
$terminal->run();
```

## Exécution

### Web
```bash
php -S localhost:8000 -t public
```

### Console
```bash
php bin/console.php app:greet PHP
# Output: Hello, PHP!
```

## Développement

### Ajouter des tests

1. Créez un nouveau fichier dans `tests/`
2. Étendez `PHPUnit\Framework\TestCase`
3. Préfixez vos méthodes de test avec `test`
4. Lancez les tests avec `composer test`

### Exemple de test
```php
<?php

namespace Rore\Tests;

use PHPUnit\Framework\TestCase;

class MyTest extends TestCase
{
    public function testSomething(): void
    {
        $this->assertTrue(true);
    }
}
```

## Licence

MIT
