<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Intranet TVS - Login</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400;600;700&display=swap">
	<style>
		* { box-sizing: border-box; }
		body {
			margin: 0;
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 24px;
			background: #f4f6f9;
			font-family: "Source Sans Pro", "Segoe UI", system-ui, -apple-system, Arial, sans-serif;
			font-size: 14px;
			color: #2f3b52;
		}
		.login-card {
			width: 100%;
			max-width: 400px;
			background: #fff;
			border: 1px solid #e3e7ee;
			border-radius: 6px;
			padding: 32px 28px 26px;
		}
		.login-logo { text-align: center; margin-bottom: 22px; }
		.login-logo img { max-width: 180px; height: auto; }
		.login-title {
			margin: 0 0 20px;
			text-align: center;
			font-size: 16px;
			font-weight: 600;
			color: #2b3a55;
		}
		.form-group { margin-bottom: 14px; }
		label {
			display: block;
			margin-bottom: 6px;
			font-size: 12px;
			font-weight: 500;
			color: #4a566b;
		}
		.form-control {
			width: 100%;
			height: 38px;
			padding: 8px 12px;
			font-size: 14px;
			color: #2f3b52;
			background: #fff;
			border: 1px solid #d7dde7;
			border-radius: 4px;
			outline: none;
		}
		.form-control:focus {
			border-color: #364E76;
			box-shadow: 0 0 0 2px rgba(54, 78, 118, .12);
		}
		.form-row {
			display: flex;
			align-items: center;
			justify-content: space-between;
			margin: 4px 0 18px;
			font-size: 13px;
		}
		.remember { display: flex; align-items: center; gap: 6px; color: #6c7a90; }
		.remember input { accent-color: #364E76; }
		.btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			width: 100%;
			height: 38px;
			padding: 8px 14px;
			font-size: 13.5px;
			font-weight: 500;
			border-radius: 4px;
			cursor: pointer;
			text-decoration: none;
			transition: background-color .15s ease, border-color .15s ease;
		}
		.btn-primary { background: #364E76; border: 1px solid #364E76; color: #fff; }
		.btn-primary:hover { background: #2a3e5c; border-color: #2a3e5c; }
		.btn-google { background: #fff; border: 1px solid #d7dde7; color: #3c495e; }
		.btn-google:hover { background: #f4f6f9; border-color: #c9d2df; }
		.divider {
			position: relative;
			text-align: center;
			margin: 18px 0;
			color: #9aa5b5;
			font-size: 12px;
		}
		.divider::before {
			content: "";
			position: absolute;
			left: 0; right: 0; top: 50%;
			height: 1px;
			background: #e3e7ee;
		}
		.divider span { position: relative; padding: 0 10px; background: #fff; }
		.alert {
			margin-bottom: 16px;
			padding: 10px 12px;
			font-size: 13px;
			border-radius: 4px;
			border-left: 3px solid #a35555;
			background: #f9eded;
			color: #6f3838;
		}
		.alert ul { margin: 0; padding-left: 18px; }
		.link-forgot {
			display: block;
			margin-top: 16px;
			text-align: center;
			font-size: 12.5px;
			color: #364E76;
			text-decoration: none;
		}
		.link-forgot:hover { color: #2a3e5c; text-decoration: underline; }
	</style>
</head>
<body>
	<div class="login-card">
		<div class="login-logo">
			<img src="{{ asset('img/the_victoria.png') }}" alt="Logo Victoria School">
		</div>
		<p class="login-title">Ingresa tus credenciales</p>

		@if ($errors->any())
		<div class="alert">
			<ul>
				@foreach ($errors->all() as $error)
				<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
		@endif

		<form method="POST" action="{{ route('login') }}">
			@csrf
			<div class="form-group">
				<label for="email">Correo electrónico</label>
				<input id="email" type="email" name="email" class="form-control" placeholder="correo@tvs.edu.co" value="{{ old('email') }}" required autofocus>
			</div>
			<div class="form-group">
				<label for="password">Contraseña</label>
				<input id="password" type="password" name="password" class="form-control" placeholder="Contraseña" required>
			</div>
			<div class="form-row">
				<label class="remember" style="margin:0;font-weight:400;">
					<input type="checkbox" name="remember"> Recordarme
				</label>
			</div>
			<button type="submit" class="btn btn-primary">Ingresar</button>
		</form>

		<div class="divider"><span>O</span></div>

		<a href="{{ route('auth.google') }}" class="btn btn-google">
			<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 48 48">
				<path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
				<path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
				<path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
				<path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
			</svg>
			<span>Iniciar sesión con Google</span>
		</a>

		<a href="{{ route('password.request') }}" class="link-forgot">¿Olvidaste tu contraseña?</a>
	</div>
</body>
</html>
