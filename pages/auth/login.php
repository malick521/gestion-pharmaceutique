<?php
session_start();
require 'connexion.php';

$erreur = "";

function test_input($data) {
    $data = trim($data);
    $data = htmlspecialchars($data);
    $data = stripslashes($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = test_input($_POST['login']);
    $password = test_input($_POST['password']);

    if (empty($login)) {
        $erreur = "Le login est obligatoire.";
    } elseif (empty($password)) {
        $erreur = "Le mot de passe est obligatoire.";
    } else {
        // hachage md5 ici
        $password_md5 = md5($password);

        $sql = "SELECT * FROM utilisateurs WHERE username = ? AND mot_de_passe = ?";
        $stmt = $connexion->prepare($sql);
        $stmt->bind_param("ss", $login, $password_md5);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            $_SESSION['id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['prenom'] = $row['prenom'];
            $_SESSION['nom'] = $row['nom'];
            $_SESSION['fonction'] = $row['fonction'];
            

            header("Location: dashboard.php");
            exit();
        } else {
            $erreur = "Login ou mot de passe incorrect.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaRIM - Connexion</title>
    <link rel="icon" type="image/x-icon" href="medicine_6374207.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #10b981;
            --primary-dark: #059669;
            --secondary-color: #3b82f6;
            --accent-color: #8b5cf6;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --text-light: #9ca3af;
            --bg-primary: #ffffff;
            --bg-secondary: #f9fafb;
            --bg-tertiary: #f3f4f6;
            --border-color: #e5e7eb;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            --radius-sm: 0.375rem;
            --radius-md: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;
            --radius-2xl: 1.5rem;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: transparent;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            position: relative;
            overflow-x: hidden;
            line-height: 1.6;
            color: var(--text-primary);
        }

        /* Particules animées en arrière-plan */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(153, 250, 246, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(119, 255, 232, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(158, 222, 246, 0.3) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
            z-index: -2;
        }

        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('medicine-blue-background-flat-lay.jpg') center/cover no-repeat;
            opacity: 0.5;
            z-index: -1;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-radius: var(--radius-2xl);
            box-shadow: 
                var(--shadow-xl),
                0 0 0 1px rgba(255, 255, 255, 0.1);
            padding: 3rem 2.5rem;
            width: 100%;
            max-width: 480px;
            position: relative;
            overflow: hidden;
            transform: translateZ(0);
        }

        /* Bordure animée */
        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--accent-color));
            background-size: 200% 100%;
            animation: gradientShift 3s ease infinite;
        }

        /* Effet de brillance */
        .login-container::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent 30%,
                rgba(255, 255, 255, 0.1) 50%,
                transparent 70%
            );
            transform: rotate(45deg);
            animation: shine 6s ease-in-out infinite;
            pointer-events: none;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 2.5rem;
            position: relative;
            z-index: 1;
        }

        .logo-section h1 {
            color: var(--text-primary);
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            letter-spacing: -0.025em;
        }

        .logo-section img {
            width: clamp(40px, 8vw, 60px);
            height: clamp(45px, 9vw, 65px);
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
            transition: transform 0.3s ease;
        }

        .logo-section img:hover {
            transform: scale(1.1) rotate(5deg);
        }

        .logo-section h2 {
            color: var(--text-secondary);
            font-size: clamp(0.875rem, 2vw, 1.125rem);
            font-weight: 400;
            margin-top: 0.25rem;
            opacity: 0.8;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .form-group i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 1.125rem;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .form-group input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            border: 2px solid var(--border-color);
            border-radius: var(--radius-lg);
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: var(--bg-secondary);
            color: var(--text-primary);
            position: relative;
        }

        .form-group input::placeholder {
            color: var(--text-light);
            font-weight: 400;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            background: var(--bg-primary);
            box-shadow: 
                0 0 0 4px rgba(16, 185, 129, 0.1),
                var(--shadow-md);
            transform: translateY(-2px);
        }

        .form-group input:focus + i {
            color: var(--primary-color);
            transform: translateY(-50%) scale(1.1);
        }

        .form-group input:valid {
            border-color: var(--primary-color);
        }

        .password-toggle {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1rem 0;
            color: var(--text-secondary);
            font-size: 0.875rem;
            cursor: pointer;
            user-select: none;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--primary-color);
        }

        .password-toggle input[type="checkbox"] {
            width: 1.25rem;
            height: 1.25rem;
            margin: 0;
            accent-color: var(--primary-color);
            cursor: pointer;
        }

        .login-btn {
            width: 100%;
            padding: 1rem 1.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border: none;
            border-radius: var(--radius-lg);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin: 1.5rem 0;
            position: relative;
            overflow: hidden;
            z-index: 1;
            letter-spacing: 0.025em;
        }

        .login-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
            z-index: -1;
        }

        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 
                0 20px 25px -5px rgba(16, 185, 129, 0.3),
                0 10px 10px -5px rgba(16, 185, 129, 0.2);
        }

        .login-btn:hover::before {
            left: 100%;
        }

        .login-btn:active {
            transform: translateY(-1px);
        }

        .login-btn i {
            margin-right: 0.5rem;
        }

        .forgot-password {
            text-align: center;
            margin: 1.5rem 0;
        }

        .forgot-password a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-md);
            position: relative;
        }

        .forgot-password a:hover {
            color: var(--primary-dark);
            background: rgba(16, 185, 129, 0.1);
            transform: translateY(-1px);
        }

        .forgot-password a i {
            margin-right: 0.5rem;
        }

        .error-message {
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            color: #dc2626;
            padding: 1rem;
            border-radius: var(--radius-lg);
            margin: 1rem 0;
            border-left: 4px solid #dc2626;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: var(--shadow-sm);
            animation: shake 0.5s ease-in-out;
        }

        .error-message i {
            font-size: 1rem;
            flex-shrink: 0;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .feature {
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.75rem;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 1rem 0.5rem;
            border-radius: var(--radius-md);
        }

        .feature:hover {
            color: var(--primary-color);
            background: rgba(16, 185, 129, 0.05);
            transform: translateY(-2px);
        }

        .feature i {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
            display: block;
            transition: transform 0.3s ease;
        }

        .feature:hover i {
            transform: scale(1.1);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes shine {
            0%, 100% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            50% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(1deg); }
            66% { transform: translateY(10px) rotate(-1deg); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 0.5rem;
            }

            .login-container {
                padding: 2rem 1.5rem;
                margin: 0.5rem;
                border-radius: var(--radius-xl);
            }

            .logo-section h1 {
                font-size: 2rem;
            }

            .form-group input {
                padding: 0.875rem 0.875rem 0.875rem 2.75rem;
                font-size: 0.875rem;
            }

            .login-btn {
                padding: 0.875rem 1.25rem;
                font-size: 0.875rem;
            }

            .features {
                grid-template-columns: repeat(3, 1fr);
                gap: 1rem;
            }
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 1.5rem 1rem;
                border-radius: var(--radius-lg);
            }

            .logo-section {
                margin-bottom: 2rem;
            }

            .logo-section h1 {
                font-size: 1.75rem;
                flex-direction: column;
                gap: 0.5rem;
            }

            .logo-section img {
                width: 45px;
                height: 50px;
            }

            .form-group {
                margin-bottom: 1.25rem;
            }

            .form-group input {
                padding: 0.75rem 0.75rem 0.75rem 2.5rem;
                font-size: 0.875rem;
            }

            .form-group i {
                font-size: 1rem;
                left: 0.875rem;
            }

            .login-btn {
                padding: 0.75rem 1rem;
                font-size: 0.875rem;
                margin: 1.25rem 0;
            }

            .features {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }

            .feature {
                padding: 0.75rem;
                font-size: 0.875rem;
            }

            .feature i {
                font-size: 1.25rem;
            }
        }

        @media (max-width: 360px) {
            .login-container {
                padding: 1.25rem 0.75rem;
            }

            .logo-section h1 {
                font-size: 1.5rem;
            }

            .logo-section img {
                width: 40px;
                height: 45px;
            }

            .form-group input {
                padding: 0.625rem 0.625rem 0.625rem 2.25rem;
                font-size: 0.8125rem;
            }

            .form-group i {
                font-size: 0.875rem;
                left: 0.75rem;
            }

            .login-btn {
                padding: 0.625rem 0.875rem;
                font-size: 0.8125rem;
            }
        }

        /* Support pour les écrans très larges */
        @media (min-width: 1200px) {
            .login-container {
                max-width: 520px;
                padding: 3.5rem 3rem;
            }

            .logo-section h1 {
                font-size: 2.75rem;
            }

            .form-group input {
                padding: 1.125rem 1.125rem 1.125rem 3.25rem;
                font-size: 1.125rem;
            }

            .login-btn {
                padding: 1.125rem 1.75rem;
                font-size: 1.125rem;
            }
        }

        /* Support pour les écrans haute résolution */
        @media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
            .login-container {
                box-shadow: 
                    var(--shadow-xl),
                    0 0 0 0.5px rgba(255, 255, 255, 0.1);
            }
        }

        /* Mode sombre automatique */
        @media (prefers-color-scheme: dark) {
            :root {
                --text-primary: #f9fafb;
                --text-secondary: #d1d5db;
                --text-light: #9ca3af;
                --bg-primary: #1f2937;
                --bg-secondary: #111827;
                --bg-tertiary: #374151;
                --border-color: #374151;
            }

            .login-container {
                background: rgba(31, 41, 55, 0.95);
                box-shadow: 
                    var(--shadow-xl),
                    0 0 0 1px rgba(255, 255, 255, 0.05);
            }
        }

        /* Animations d'entrée */
        .login-container {
            animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-group {
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            animation-fill-mode: both;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .password-toggle { animation-delay: 0.3s; }
        .login-btn { animation-delay: 0.4s; }
        .forgot-password { animation-delay: 0.5s; }
        .features { animation-delay: 0.6s; }

        /* Amélioration de l'accessibilité */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Focus visible pour l'accessibilité */
        .form-group input:focus-visible,
        .login-btn:focus-visible,
        .forgot-password a:focus-visible {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="logo-section">
        <h1>
            <img src="medicine_6374207.png" alt="PharmaRIM Logo">
            PharmaRIM
        </h1>
        <h2>Gestion de Pharmacie</h2>
    </div>

    <form action="" method="POST">
        <div class="form-group">
            <input type="text" name="login" placeholder="Nom d'utilisateur" required autocomplete="username">
            <i class="fas fa-user"></i>
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Mot de passe" required id="pwd" autocomplete="current-password">
            <i class="fas fa-lock"></i>
        </div>

        <div class="password-toggle">
            <input type="checkbox" id="showPassword" onclick="togglePassword()">
            <label for="showPassword">Afficher le mot de passe</label>
        </div>

        <button type="submit" class="login-btn">
            <i class="fas fa-sign-in-alt"></i> Se connecter
        </button>

        <div class="forgot-password">
            <a href="forgotpass.php">
                <i class="fas fa-key"></i> Mot de passe oublié ?
            </a>
        </div>

        <?php if (!empty($erreur)) { ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                <?= $erreur ?>
            </div>
        <?php } ?>
    </form>

    <div class="features">
        <div class="feature">
            <i class="fas fa-shield-alt"></i>
            Sécurisé
        </div>
        <div class="feature">
            <i class="fas fa-clock"></i>
            24/7
        </div>
        <div class="feature">
            <i class="fas fa-mobile-alt"></i>
            Responsive
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const passwordField = document.getElementById('pwd');
    const checkbox = document.getElementById('showPassword');
    
    if (checkbox.checked) {
        passwordField.type = 'text';
    } else {
        passwordField.type = 'password';
    }
}

// Animations et interactions améliorées
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('input[type="text"], input[type="password"]');
    const loginBtn = document.querySelector('.login-btn');
    
    // Animation des champs de saisie
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });

        // Validation en temps réel
        input.addEventListener('input', function() {
            if (this.value.length > 0) {
                this.classList.add('has-content');
            } else {
                this.classList.remove('has-content');
            }
        });
    });

    // Animation du bouton au survol
    loginBtn.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-3px) scale(1.02)';
    });

    loginBtn.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
    });

    // Effet de ripple sur le bouton
    loginBtn.addEventListener('click', function(e) {
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
        `;
        
        this.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    });

    // Prévention de la soumission multiple
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Connexion...';
        
        // Réactiver après 3 secondes au cas où
        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Se connecter';
        }, 3000);
    });
});

// Animation ripple
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Détection de la préférence de mouvement réduit
if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.body.style.setProperty('--animation-duration', '0.01ms');
}
</script>

</body>
</html>


