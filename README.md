# Twilio Voice for TastyIgniter

Adds a **Send Twilio Voice call** action to TastyIgniter's automations: phone a number and read a
message aloud when the call is answered. For example, ring the kitchen phone when an order is
placed, so a new order isn't missed when nobody is watching the screen.

You need a [Twilio](https://www.twilio.com) account with a phone number that has Voice enabled.
Twilio charges for each call.

Built for TastyIgniter v4. The TastyIgniter v3 version is on the `v3` branch.

## Installation

### From GitHub (git clone)

From your TastyIgniter root folder, clone the extension into `extensions/cupnoodles/twiliovoice`. The
folder name matters: TastyIgniter finds extensions at `extensions/<vendor>/<name>`. The extension
uses Twilio's PHP library, so install it with Composer as well:

```bash
git clone https://github.com/CupNoodles/ti-ext-twiliovoice.git extensions/cupnoodles/twiliovoice
composer require twilio/sdk:^8.0
php artisan igniter:up
```

To update later:

```bash
cd extensions/cupnoodles/twiliovoice
git pull
cd ../../..
php artisan igniter:up
```

### With Composer, from GitHub

```bash
composer config repositories.cupnoodles-twiliovoice vcs https://github.com/CupNoodles/ti-ext-twiliovoice
composer require cupnoodles/ti-ext-twiliovoice:dev-master
php artisan igniter:up
```

Once a version is tagged, you can require `^4.0` instead of `dev-master`.

### Upgrading from v3

Replace the v3 folder with this version (and remove its `vendor` folder), then run
`php artisan igniter:up`. Your Twilio settings and automations are kept.

## Setting up

1. In **System > Settings > Twilio Voice**, enter:
   - **Twilio phone number**: the number calls come from, in
     [E.164 format](https://www.twilio.com/docs/glossary/what-e164), eg. `+12125551234`.
   - **Account SID** and **Auth token**: from the Account Info panel on your
     [Twilio console](https://console.twilio.com) home page. Not an API key.
2. In **Tools > Automations**, create an automation for the event you want, eg. **Order Placed
   Event**, with any conditions (such as only orders for today).
3. Add the **Send Twilio Voice call** action, with the number to call (E.164 format) and the
   message to read. Keep the message short; Twilio charges by the minute.

If a call fails (eg. Twilio rejects the number, or the settings are missing), the reason is recorded
in the automation's logs. Twilio doesn't retry calls that aren't answered or are busy, so the call
is missed if nobody picks up.

## Development

Tests use Pest and [sampoyigi/testbench](https://github.com/sampoyigi/testbench), with a fake HTTP
client in place of Twilio's API, so they don't make calls or need Twilio credentials. Copy
`phpunit.xml.dist` to `phpunit.xml` and point it at a test database, then:

```bash
composer install
vendor/bin/pest
```

## License

MIT, see [LICENSE](LICENSE).
