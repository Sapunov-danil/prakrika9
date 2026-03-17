<?php
	session_start();
	session_destroy();

	// Чистим JWT-токен для localhost (основной сайт открывается через http://localhost/...)
	setcookie('token', '', time() - 3600, '/');
?>