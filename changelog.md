## 3.0.0

- Laravel 12.x and 13.x support, PHP 8.2+ (drops Laravel 6/7)
- Uses Laravel's HTTP client (compatible with `Http::fake()`), Guzzle 7
- `send()` now returns `Illuminate\Http\Client\Response`
- Throws `MailjetSmsException` on missing config or API errors instead of failing silently
- Fix: SSL verification was disabled
- Fix: invalid `Content-Type` header (`appliction/json`)
- Fix: the notification channel never detected a successful send
- Notification channel falls back to `routeNotificationForMailjetSms()` and supports on-demand notifications
- `toMailjetSms()` may return a plain string
- New `MAILJETSMS_TIMEOUT` option
- Test suite (Orchestra Testbench) and GitHub Actions CI

## 2.2.0

- Laravel 8.x, 9.x and 10.x support

## 2.1.0

- Laravel 7.x support

## 2.0.0

- Laravel 6