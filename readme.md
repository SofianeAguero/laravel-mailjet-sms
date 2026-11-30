# Laravel Mailjet SMS

Ce plugin vous permet d'envoyer des SMS et des notifications SMS via [Mailjet](https://www.mailjet.com/sms/) depuis votre application Laravel. 
Attention, Mailjet autorise uniquement les SMS transactionnels.

## Sommaire

- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Notifications](#notifications)
- [Support](#support)
- [Auteur](#auteur)
- [Licence](#licence)

## Requirements

- PHP >= 8.2 (8.3 pour Laravel 13)
- Laravel 12.x ou 13.x
- Un compte Mailjet avec un token SMS

### Laravel support

| Version       | Release       |
|:-------------:|:-------------:|
| 12.x, 13.x    | 3.0           |
| 8.x ... 10.x  | 2.2           |
| 6.x, 7.x      | 2.1           |
| 6.x           | 2.0           |
| 5.8...5.3     | 1.0           |

## Installation

- Installation via composer :  
```bash
composer require lab404/laravel-mailjet-sms
```

Le ServiceProvider est découvert automatiquement par Laravel.

- (Facultatif) Publiez le fichier de config **mailjetsms** :  
```bash
php artisan vendor:publish --provider="Lab404\LaravelMailjetSms\ServiceProvider"
```

- Configurez le plugin dans votre `.env` (ou le fichier de config)
```
MAILJETSMS_TOKEN="Votre token Mailjet"
MAILJETSMS_FROM="APPNAME"
# Facultatif
MAILJETSMS_TIMEOUT=5
```

## Usage

Envoyer un SMS :
```php
// Globalement
app('mailjetsms')->send("Elle est où la poulette ?", "+33610203040");

// DI
public function myMethod(\Lab404\LaravelMailjetSms\MailjetSms $mailjet) {
    $mailjet->send("C'est pas faux", "+33610203040");  
}
```

`send()` retourne une `Illuminate\Http\Client\Response` (`$response->json('MessageId')`, etc.).
En cas d'erreur (token manquant, refus de l'API Mailjet…), une `Lab404\LaravelMailjetSms\Exceptions\MailjetSmsException` est levée ;
la réponse HTTP est disponible dans `$exception->response`.

### Tests

L'envoi passe par le client HTTP de Laravel : vous pouvez donc utiliser `Http::fake()` dans vos tests.

```php
Http::fake(['api.mailjet.com/*' => Http::response(['MessageId' => '1'])]);
```

## Notifications

Ce plugin est compatible avec les [notifications Laravel](https://laravel.com/docs/notifications).

```php
namespace App\Notifications;

use Lab404\LaravelMailjetSms\MailjetSmsChannel;
use Lab404\LaravelMailjetSms\MailjetSmsMessage;
use Illuminate\Notifications\Notification;

class ExampleNotification extends Notification
{
    public function via(object $notifiable): array
    {
        return [MailjetSmsChannel::class];
    }
    
    public function toMailjetSms(object $notifiable): MailjetSmsMessage
    {
    	return new MailjetSmsMessage(
    	    "C'est ça que vous appelez une fondue ?", 
    	    $notifiable->phonenumber
        );
    }
}
```

Si le destinataire n'est pas précisé dans le message, il est lu sur le notifiable via `routeNotificationForMailjetSms()` :

```php
class User extends Authenticatable
{
    use Notifiable;

    public function routeNotificationForMailjetSms($notification): ?string
    {
        return $this->phone_number;
    }
}
```

Notifications à la demande :

```php
Notification::route(MailjetSmsChannel::class, '+33610203040')
    ->notify(new ExampleNotification());
```

`toMailjetSms()` peut aussi retourner une simple chaîne de caractères.

### API

**Lab404\LaravelMailjetSms\MailjetSmsMessage**

```
    // Constructeur
    (new MailjetSmsMessage(string $message, string $to))
    // ou
    MailjetSmsMessage::create(string $message, string $to)
    
    // Spécifier le destinataire
        ->to(string $to)
        
    // Spécifier l'expéditeur
        ->from(string $from)
        
    // Nettoyer les caractères unicodes
        ->unicode(bool $unicode = true)

    // Getters
        ->getMessage(), ->getTo(), ->getFrom()
```

### Un mot sur l'unicode

Par défaut les caractères unicodes sont envoyés dans le SMS. La méthode `unicode(bool $unicode = true)`, permet d'activer ou non l'unicode.
Une fois désactivé, l'unicode sera nettoyé pour ne laisser place qu'aux [caractères GSM 03.38](https://www.etsi.org/deliver/etsi_gts/03/0338/05.00.00_60/gsmts_0338v050000p.pdf).

## Mise à jour depuis la 2.x

- PHP 8.2+ et Laravel 12/13 requis.
- `MailjetSms::send()` retourne une `Illuminate\Http\Client\Response` au lieu d'une `Psr\Http\Message\ResponseInterface` (utilisez `->toPsrResponse()` si besoin).
- Les erreurs ne sont plus ignorées silencieusement : une `MailjetSmsException` est levée.
- La vérification SSL n'est plus désactivée.

## Support

N'hésitez pas à utiliser le gestion d'issus pour vos retours.

## Auteur

[Marceau Casals](https://www.404lab.fr)

## Licence

MIT
