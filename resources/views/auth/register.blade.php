<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte — Immo Prestige</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
        }

        .register-card {
            background: white;
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            font-size: 28px;
            color: #1a1a2e;
            font-weight: 700;
        }

        .logo h1 span { color: #c9a84c; }
        .logo p { color: #888; font-size: 14px; margin-top: 5px; }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 5px;
        }

        .form-group.full { grid-column: 1 / -1; }

        label {
            font-size: 13px;
            font-weight: 600;
            color: #555;
        }

        input {
            padding: 11px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
            width: 100%;
        }

        input:focus { border-color: #c9a84c; }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #c9a84c, #a8832a);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: opacity 0.3s;
        }

        .btn-register:hover { opacity: 0.9; }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #888;
        }

        .login-link a {
            color: #c9a84c;
            font-weight: 600;
            text-decoration: none;
        }

        .error {
            background: #ffe0e0;
            color: #d32f2f;
            padding: 10px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .divider {
            text-align: center;
            color: #888;
            font-size: 13px;
            margin: 20px 0 15px;
            position: relative;
        }

        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background: #e0e0e0;
        }

        .divider::before { left: 0; }
        .divider::after { right: 0; }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="logo">
            <h1>Immo <span>Prestige</span></h1>
            <p>Créez votre compte client gratuitement</p>
        </div>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="/register">
            @csrf
            <div class="form-grid">

                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nom"
                           value="{{ old('nom') }}"
                           placeholder="Votre nom" required>
                </div>

                <div class="form-group">
                    <label>Prénom *</label>
                    <input type="text" name="prenom"
                           value="{{ old('prenom') }}"
                           placeholder="Votre prénom" required>
                </div>

                <div class="form-group full">
                    <label>Email *</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="votre@email.com" required>
                </div>

                <div class="form-group full">
                    <label>Téléphone *</label>
                    <input type="text" name="telephone"
                           value="{{ old('telephone') }}"
                           placeholder="06 00 00 00 00" required>
                </div>

                <div class="form-group full">
                    <label>Mot de passe *</label>
                    <input type="password" name="mot_de_passe"
                           placeholder="Minimum 6 caractères" required>
                </div>

            </div>

            <button type="submit" class="btn-register">
                ✅ Créer mon compte
            </button>
        </form>

        <div class="divider">Déjà un compte ?</div>

        <div class="login-link">
            <a href="/login">→ Se connecter</a>
        </div>
    </div>
</body>
</html>