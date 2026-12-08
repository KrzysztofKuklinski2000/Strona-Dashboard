<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Potwierdź zapis</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
  <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #f4f4f4; padding: 20px;">
    <tr>
      <td align="center">
        <table width="600" border="0" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
          <tr>
            <td style="background-color: #e53e3e; padding: 30px; text-align: center;">
              <h1 style="color: #ffffff; margin: 0; font-size: 24px;">Potwierdź zapis</h1>
            </td>
          </tr>
          <tr>
            <td style="padding: 40px 30px; color: #333333; line-height: 1.6; font-size: 16px;">
                <p style="margin-top: 0;">Cześć!</p>
                <p>Jeśli chcesz otrzymywać informacje o zmianach w grafiku treningów Klubu Karate Kyokushin w Wejherowie i Redzie, potwierdź zapis:
                </p>
              
              <div style="text-align: center; margin: 30px 0;">
                <a href="<?= htmlspecialchars($confirmUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" style="background-color: #e53e3e; color: #ffffff; text-decoration: none; padding: 15px 30px; border-radius: 4px; font-weight: bold; display: inline-block;">
                    Potwierdź zapis</a>
              </div>

                <p>
                    Link jest ważny przez 24 godziny. Jeśli wygaśnie, wpisz ponownie swój adres w formularzu powiadomień.
                </p>

              <p>Jeśli przycisk nie działa, skopiuj ten adres do przeglądarki:<br>
                  <small>
                      <?= htmlspecialchars($confirmUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                  </small>
              </p>

              <p>Jeśli to nie Ty podałeś ten adres, zignoruj tę wiadomość. Bez potwierdzenia nie włączymy powiadomień.</p>
              <p style="font-size: 13px;">
                  Administratorem danych jest <?= htmlspecialchars(\App\Privacy\SubscriptionPrivacy::CONTROLLER_NAME, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>.
                  <a href="<?= htmlspecialchars($baseUrl . \App\Privacy\SubscriptionPrivacy::PATH, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Informacja o przetwarzaniu danych i Twoich prawach</a>.
              </p>
              <p style="margin-bottom: 0;">Pozdrawiamy,<br><strong>Klub Karate Kyokushin</strong></p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
