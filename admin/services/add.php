<?php 
include '../../includes/auth.php';
checkAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    
    // Validation des données...
    
    // Insertion dans la base de données
    $stmt = $conn->prepare("INSERT INTO services (name, description, price) VALUES (?, ?, ?)");
    $stmt->execute([$name, $description, $price]);
    
    $_SESSION['success_message'] = "Service ajouté avec succès!";
    header("Location: list.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Service</title>
    <!-- Inclure les CSS -->
</head>
<body>
    <!-- Inclure la sidebar -->
    
    <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Ajouter un Service</h1>
        </div>
        
        <form method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Nom du service</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
            </div>
            
            <div class="mb-3">
                <label for="price" class="form-label">Prix (€)</label>
                <input type="number" step="0.01" class="form-control" id="price" name="price" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Ajouter</button>
            <a href="list.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html>