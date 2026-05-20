# True Sparkle Services

Website for True Sparkle Services, a professional cleaning company based in Wythenshawe, Manchester. They cover domestic and commercial cleaning across Manchester, Sale, Baguley, and the Airport area.

Built as a single-page PHP application with a booking/contact form, service cards with a product shop, a customer review system, an AI chatbot, and a Google Maps embed.

**Stack:** PHP, vanilla CSS, JavaScript, Web3Forms

## Setup

Clone the repo and serve it with a PHP server:

```bash
php -S localhost:8000
```

Or deploy to Apache/Nginx in the usual way.

### Contact form

The booking form uses [Web3Forms](https://web3forms.com). Open `index.php`, find the hidden input near the booking form, and replace the placeholder with your own access key:

```html
<input type="hidden" name="access_key" value="{your api here}">
```

### Reviews

Customer reviews are stored in `reviews.json`, which is excluded from the repo. The file is created automatically on first form submission. No database needed.
