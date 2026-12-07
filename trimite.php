<?php
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// =========================================================================
// CONFIGURARE SMTP (Completează datele contului de email din cPanel)
// =========================================================================
$smtp_host = "mail.[DOMENIU_CLIENT]"; 		// Serverul SMTP al găzduirii tale
$smtp_port = 465;                              		// 465 pentru SSL (recomandat) sau 587 pentru TLS
$smtp_secure = "ssl";                          		// "ssl" (port 465) sau "tls" (port 587)
$smtp_user = "contact@[DOMENIU_CLIENT]"; 	// Adresa de email creată pe server
$smtp_pass = "[PAROLA_EMAIL]";           		// Parola adresei de email de mai sus

$destinatar = "[EMAIL_CLIENT]";      	// Adresa unde primești mesajele
$nume_expeditor = "Site [DOMENIU_CLIENT]";
// =========================================================================

// Preluare și curățare date din formular
$nume = isset($_POST['nume']) ? strip_tags(trim($_POST['nume'])) : '';
$telefon = isset($_POST['telefon']) ? strip_tags(trim($_POST['telefon'])) : '';
$email_client = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$mesaj = isset($_POST['mesaj']) ? strip_tags(trim($_POST['mesaj'])) : '';
$acord_gdpr = isset($_POST['gdpr']) ? $_POST['gdpr'] : '';

$nume = str_replace(array("\r", "\n"), ' ', $nume);
$telefon = str_replace(array("\r", "\n"), ' ', $telefon);
$email_client = str_replace(array("\r", "\n"), '', $email_client);

$eroare = "";
if (empty($nume) || empty($telefon) || empty($mesaj)) {
    $eroare = "Te rugăm să completezi toate câmpurile obligatorii (Nume, Telefon și Detalii lucrare).";
} elseif (!empty($email_client) && !filter_var($email_client, FILTER_VALIDATE_EMAIL)) {
    $eroare = "Adresa de e-mail introdusă nu este validă.";
} elseif ($acord_gdpr !== 'da') {
    $eroare = "Pentru a trimite cererea, este necesar să bifezi acordul privind prelucrarea datelor (GDPR).";
}

// Funcție nativă PHP pentru trimitere email prin SMTP autentificat
function trimiteEmailSMTP($host, $port, $secure, $user, $pass, $fromName, $to, $subject, $body) {
    $protocol = ($secure === 'ssl') ? 'ssl://' : '';
    $socket = @fsockopen($protocol . $host, $port, $errno, $errstr, 15);
    if (!$socket) {
        return "Nu s-a putut conecta la serverul SMTP ($errstr).";
    }

    $read = function() use ($socket) {
        $data = "";
        while ($str = fgets($socket, 515)) {
            $data .= $str;
            if (substr($str, 3, 1) === " ") break;
        }
        return $data;
    };

    $send = function($cmd) use ($socket, $read) {
        fputs($socket, $cmd . "\r\n");
        return $read();
    };

    $read(); // Salutul inițial al serverului
    $send("EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost'));

    if ($secure === 'tls') {
        $send("STARTTLS");
        if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            fclose($socket);
            return "Eroare la activarea criptării TLS.";
        }
        $send("EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost'));
    }

    // Autentificare SMTP
    $auth = $send("AUTH LOGIN");
    if (substr($auth, 0, 3) !== "334") {
        fclose($socket);
        return "Serverul SMTP nu a acceptat autentificarea LOGIN.";
    }
    $send(base64_encode($user));
    $auth_pass = $send(base64_encode($pass));
    if (substr($auth_pass, 0, 3) !== "235") {
        fclose($socket);
        return "Parola sau utilizatorul SMTP sunt incorecte.";
    }

    // Expeditor și destinatar
    $send("MAIL FROM: <" . $user . ">");
    $rcpt = $send("RCPT TO: <" . $to . ">");
    if (substr($rcpt, 0, 3) !== "250") {
        fclose($socket);
        return "Adresa destinatarului a fost respinsă de server.";
    }

    // Conținut mesaj
    $send("DATA");
    $subiect_encodat = "=?UTF-8?B?" . base64_encode($subject) . "?=";
    $nume_encodat = "=?UTF-8?B?" . base64_encode($fromName) . "?=";

    $headers = "Date: " . date("r") . "\r\n";
    $headers .= "From: " . $nume_encodat . " <" . $user . ">\r\n";
    $headers .= "To: <" . $to . ">\r\n";
    $headers .= "Subject: " . $subiect_encodat . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "Content-Transfer-Encoding: 8bit\r\n\r\n";

    // Protecție punct solitar pe linie conform standardului RFC SMTP
    $body_safe = preg_replace('/^\./m', '..', $body);

    $rezultat = $send($headers . $body_safe . "\r\n.");
    $send("QUIT");
    fclose($socket);

    if (substr($rezultat, 0, 3) !== "250") {
        return "Eroare la trimiterea conținutului mesajului.";
    }

    return true;
}

$trimis_cu_succes = false;

if (empty($eroare)) {
    $subiect = "Cerere nouă de ofertă de pe [DOMENIU_CLIENT] - " . $nume;

    $corp_email = "Ai primit o nouă cerere de estimare/contact de pe site-ul [DOMENIU_CLIENT]:\r\n";
    $corp_email .= "==================================================\r\n";
    $corp_email .= "Nume client: " . $nume . "\r\n";
    $corp_email .= "Telefon: " . $telefon . "\r\n";
    $corp_email .= "E-mail client: " . $email_client . "\r\n";
    $corp_email .= "Acord GDPR: Confirmat\r\n";
    $corp_email .= "Data trimiterii: " . date("d.m.Y H:i") . "\r\n";
    $corp_email .= "==================================================\r\n";
    $corp_email .= "Detalii despre lucrare/mesaj:\r\n" . $mesaj . "\r\n";
    $corp_email .= "==================================================\r\n";
    

    $status = trimiteEmailSMTP(
        $smtp_host,
        $smtp_port,
        $smtp_secure,
        $smtp_user,
        $smtp_pass,
        $nume_expeditor,
        $destinatar,
        $subiect,
        $corp_email
    );

    if ($status === true) {
        $trimis_cu_succes = true;
    } else {
        $eroare = "Mesajul nu a putut fi trimis momentan. Te rugăm să ne suni direct la [TELEFON_CLIENT].";
        // Pentru depanare (poți decomenta linia de mai jos dacă vrei să vezi eroarea tehnică exactă):
        // $eroare .= " (" . $status . ")";
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmare Mesaj - [DENUMIRE_FIRMA_CLIENT]</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="subpage-header" id="acasa">
        <div class="navbar">
            <div class="container">
                <a href="index.html" class="logo">Reparații<span>&</span>Construcții</a>
                <nav>
                    <ul>
                        <li><a href="index.html#acasa">Acasă</a></li>
                        <li><a href="index.html#servicii">Servicii</a></li>
                        <li><a href="index.html#despre">Despre Noi</a></li>
                        <li><a href="index.html#galerie">Galerie</a></li>
                        <li><a href="index.html#contact">Contact</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <section class="legal-page">
        <div class="container">
            <div class="legal-box" style="text-align: center; max-width: 650px; margin: 0 auto;">
                <?php if ($trimis_cu_succes): ?>
                    <h1 style="color: #16a34a; margin-bottom: 15px;">&#10004; Cererea a fost trimisă cu succes!</h1>
                    <p>Îți mulțumim, <strong><?php echo htmlspecialchars($nume, ENT_QUOTES, 'UTF-8'); ?></strong>!</p>
                    <p>Am primit solicitarea ta și te vom contacta în cel mai scurt timp la numărul <strong><?php echo htmlspecialchars($telefon, ENT_QUOTES, 'UTF-8'); ?></strong>.</p>
                    <p style="margin-top: 15px; font-size: 0.9rem; color: #64748b;">Pentru urgențe ne poți apela direct la <strong>[TELEFON_CLIENT]</strong>.</p>
                <?php else: ?>
                    <h1 style="color: #dc2626; margin-bottom: 15px;">&#9888; Mesajul nu a putut fi trimis</h1>
                    <p><?php echo htmlspecialchars($eroare, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>

                <div style="margin-top: 30px;">
                    <a href="index.html" class="btn">&larr; Înapoi la pagina principală</a>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>Date Identificare</h4>
                    <p><strong>Denumire:</strong> [DENUMIRE_FIRMA_CLIENT]</p>
                    <p><strong>Sediu Profesional:</strong> [ADRESA_SEDIU_CLIENT]</p>
                    <p><strong>CUI:</strong> [CUI_CLIENT]</p>
                    <p><strong>Nr. Reg. Com.:</strong> [NR_REG_COM_CLIENT]</p>
                    <p><strong>E-mail:</strong> <a href="mailto:[EMAIL_CLIENT]">[EMAIL_CLIENT]</a></p>
                    <p><strong>Tel:</strong> <a href="tel:[TELEFON_CLIENT]">[TELEFON_CLIENT]</a></p>
                </div>
                <div class="footer-col">
                    <h4>Informații Utile</h4>
                    <ul class="footer-links">
                        <li><a href="politica-confidentialitate.html">Politica de Confidențialitate</a></li>
                        <li><a href="protectia-datelor-gdpr.html">Protecția Datelor (GDPR)</a></li>
                        <li><a href="termeni-si-conditii.html">Termeni și Condiții</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Protecția Consumatorului</h4>
                    <div class="anpc-badges">
                        <a href="https://anpc.ro" target="_blank" rel="nofollow noopener"><img src="img/anpc-sal.png" alt="ANPC - SAL"></a>
                        <a href="https://europa.eu" target="_blank" rel="nofollow noopener"><img src="img/anpc-sol.png" alt="ANPC - SOL"></a>
                    </div>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="footer-bottom">
			<p>
				Copyright &copy; 2026 I.T.SANATESCU. 
				All Rights Reserved.
				Project Developed and Administered by I.T.SANATESCU.
			</p>
            </div>
        </div>
    </footer>

</body>
</html>
