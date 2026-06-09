<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion</title>
  
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  
  <style>
    body {
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #1e293b; /* même couleur que sidebar */
    }
  
    .login-card {
      width: 400px;
      border-radius: 15px;
    }
  
    .card-title {
      font-weight: bold;
      color: #1e293b;
    }
  
    .btn-primary {
      background-color: #0d6efd;
      border: none;
    }
  
    .btn-primary:hover {
      background-color: #0b5ed7;
    }
  </style>
</head>
<body>
  
<div class="card login-card shadow p-4">
  
  <h4 class="card-title text-center mb-4">
    🔐 Connexion
  </h4>
  
  <form action="../controllers/connexion/loginController.php" method="post">
  
    <!-- Email -->
    <div class="mb-3">
      <label class="form-label">Email</label>
      <div class="input-group">
        <span class="input-group-text">
          <i class="bi bi-envelope"></i>
        </span>
        <input type="email" class="form-control" placeholder="Entrer votre email" required name="email">
      </div>
    </div>
  
    <!-- Password -->
    <div class="mb-3">
      <label class="form-label">Mot de passe</label>
      <div class="input-group">
        <span class="input-group-text">
          <i class="bi bi-lock"></i>
        </span>
        <input type="password" class="form-control" placeholder="Entrer votre mot de passe" required name="password">
      </div>
    </div>
  
    <!-- Options -->
    <div class="d-flex justify-content-between mb-3">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="remember">
        <label class="form-check-label">Se souvenir</label>
      </div>
      <a href="#">Mot de passe oublié ?</a>
    </div>
  
    <!-- Button -->
    <div class="d-grid">
      <button type="submit" class="btn btn-primary">
        Se connecter
      </button>
    </div>
  
  </form>
  
  <div class="text-center mt-3">
    <small class="text-muted">© 2026 Dashboard</small>
  </div>
  
</div>
  
</body>
</html>