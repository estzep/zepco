<?php
$initParams = '';
try {
	if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $initParams = http_build_query([
			'name' => $_POST['name'],
			'email' => $_POST['email'],
			'telFijo' => $_POST['telFijo'],
			'telCelular' => $_POST['telCelular'],
			'service' => $_POST['service'],
			'message' => $_POST['message'],
			'contactMethod' => $_POST['contactMethod']
		]);

        $servicesData = json_decode(file_get_contents(__DIR__ . '/../../data/services.json'), true);
        $services = $servicesData['services'] ?? [];

        $contactMethods = [
            "email" => "Email",
            "telCelular" => "Teléfono celular (Llamada - WhatsApp - Mensaje de Texto)",
            "telFijo" => "Teléfono fijo"
        ];
		
		$name = trim($_POST['name'] ?? throw new Exception("name"));
		$email = trim($_POST['email'] ?? throw new Exception("email"));
		$telFijo = trim($_POST['telFijo'] ?? throw new Exception("telFijo"));
		$telCelular = trim($_POST['telCelular'] ?? throw new Exception("telCelular"));
        $serviceId = $_POST['service'] ?? throw new Exception("service");
		$message = trim($_POST['message'] ?? throw new Exception("message"));
		$contactMethodId = $_POST['contactMethod'] ?? throw new Exception("contactMethod");
		$contactMethod = $contactMethods[$contactMethodId] ?? throw new Exception("contactMethod");

		if ($name === '' || $message === '' || $telCelular === '' || strlen($name) > 120 || strlen($message) > 5000) {
			throw new Exception("error");
		}
		if (preg_match('/[\r\n\0]/', $name . $email . $telFijo . $telCelular)) {
			throw new Exception("header");
		}

		$service = null;
		foreach ($services as $s) {
			if ($s['id'] == $serviceId) {
				$service = $s['title'];
				break;
			}
		}
		if (!$service) {
			throw new Exception("service");
		}

		if (!filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[<>]/', $email)) {
			throw new Exception("email");
		}

		$e = fn($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
		$zepcoEmail = "contacto@zepco.mx";
		$from = '"Zepeda & Torres Abogados" <' . $zepcoEmail . '>';
		$cmReason = 'Zepeda & Torres Abogados - ' . $name;
		$cmMessage = nl2br($e($message), false);
		$cmName = $e($name);
		$cmTelFijo = $e($telFijo);
		$cmTelCelular = $e($telCelular);
		$cmEmail = $e($email);
        $cmService = $e($service);
		$cmContactMethod = $e($contactMethod);
		$cmMail = str_replace(
			[
				'{{reason}}',
				'{{message}}',
				'{{name}}',
				'{{telFijo}}',
				'{{telCelular}}',
				'{{email}}',
                '{{service}}',
				'{{contactMethod}}'
			],
			[$e($cmReason), $cmMessage, $cmName, $cmTelFijo, $cmTelCelular, $cmEmail, $cmService, $cmContactMethod],
			file_get_contents(__DIR__ . '/../ContactMail.html')
		);

		$subject = preg_match('/[^\x20-\x7E]/', $cmReason) ? '=?UTF-8?B?' . base64_encode($cmReason) . '?=' : $cmReason;
		$headers = implode("\r\n", [
			'MIME-Version: 1.0',
			'Content-Type: text/html; charset=UTF-8',
			'From: ' . $from,
			'Reply-To: =?UTF-8?B?' . base64_encode($name) . '?= <' . $email . '>'
		]);
		$envelope = '-f' . $zepcoEmail;
		$confirmSubject = 'Recibimos tu mensaje - Zepeda & Torres Abogados';
		$confirm = strtr(file_get_contents(__DIR__ . '/../ContactConfirmation.html'), [
			'{{title}}' => $confirmSubject,
			'{{name}}' => $cmName
		]);
		$confirmHeaders = implode("\r\n", [
			'MIME-Version: 1.0',
			'Content-Type: text/html; charset=UTF-8',
			'From: ' . $from,
			'Reply-To: ' . $from
		]);

		if (mail($zepcoEmail, $subject, $cmMail, $headers, $envelope)) {
			// Best-effort. A failed confirmation must not make the visitor resubmit.
			mail($email, $confirmSubject, $confirm, $confirmHeaders, $envelope);
			header("Location: /?mail=sent");
			exit();
		}

		throw new Exception("error");
	} else {
		throw new Exception("error");
	}
} catch (Throwable $e) {
	header("Location: /?" . ($initParams === '' ? '' : $initParams . '&') . "mail=error");
	exit();
}
?>
