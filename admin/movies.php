<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

// Add new movie
if (isset($_POST["add_movie"])) {
    $title = $_POST["title"];
    $desc = $_POST["description"];
    $poster = $_POST["poster_url"];

    $stmt = $pdo->prepare("INSERT INTO movie_list (title, description, poster_url) VALUES (?, ?, ?)");
    $stmt->execute([$title, $desc, $poster]);
    header("Location: movies.php");
    exit;
}

// Update movie
if (isset($_POST["update_movie"])) {
    $id = $_POST["id"];
    $title = $_POST["title"];
    $desc = $_POST["description"];
    $poster = $_POST["poster_url"];

    $stmt = $pdo->prepare("UPDATE movie_list SET title=?, description=?, poster_url=? WHERE id=?");
    $stmt->execute([$title, $desc, $poster, $id]);
    header("Location: movies.php");
    exit;
}

// Delete movie
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $pdo->prepare("DELETE FROM movie_list WHERE id=?")->execute([$id]);
    header("Location: movies.php");
    exit;
}

// Fetch all movies
$movies = $pdo->query("SELECT * FROM movie_list ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Movies | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#0d0d0d; color:white;">

<!-- Sidebar -->
<?php include "sidebar.php"; ?>

<div style="margin-left:240px; padding:25px;">

<h2 class="fw-bold">🎬 Manage Movies</h2>
<hr>

<!-- Add Movie Form -->
<form method="POST" class="mb-4">
  <h5>Add New Movie</h5>
  <div class="row">
    <div class="col-md-3">
      <input type="text" name="title" class="form-control" placeholder="Movie Title" required>
    </div>
    <div class="col-md-5">
      <input type="text" name="description" class="form-control" placeholder="Description" required>
    </div>
    <div class="col-md-3">
      <input type="text" name="poster_url" class="form-control" placeholder="Poster Image URL" required>
    </div>
    <div class="col-md-1">
      <button class="btn btn-primary w-100" name="add_movie">Add</button>
    </div>
  </div>
</form>

<!-- Movies Table -->
<table class="table table-dark table-bordered table-hover align-middle">
  <tr class="text-center">
    <th>#</th>
    <th>Poster</th>
    <th>Movie Title</th>
    <th>Description</th>
    <th>Actions</th>
  </tr>

  <?php foreach ($movies as $m): ?>
  <tr>
    <td class="text-center"><?= $m["id"] ?></td>
    <td class="text-center"><img src="<?= $m["poster_url"] ?>" width="70"></td>
    <td><?= $m["title"] ?></td>
    <td><?= $m["description"] ?></td>
    <td class="text-center">
      <!-- Edit Button -->
      <button class="btn btn-warning btn-sm" onclick="editMovie(<?= $m['id'] ?>, `<?= addslashes($m['title']) ?>`, `<?= addslashes($m['description']) ?>`, `<?= addslashes($m['poster_url']) ?>`)">Edit</button>

      <!-- Delete Button -->
      <a href="movies.php?delete=<?= $m['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this movie?')">Delete</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

<!-- EDIT POPUP FORM -->
<div id="editBox" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
background:rgba(0,0,0,0.7); justify-content:center; align-items:center;">
  <form method="POST" style="background:#1c1c1c; padding:25px; width:420px; border-radius:10px;">
    <h4 class="text-center mb-3">Edit Movie</h4>
    <input type="hidden" name="id" id="editId">

    <label>Title</label>
    <input type="text" class="form-control mb-2" name="title" id="editTitle" required>

    <label>Description</label>
    <input type="text" class="form-control mb-2" name="description" id="editDesc" required>

    <label>Poster URL</label>
    <input type="text" class="form-control mb-2" name="poster_url" id="editPoster" required>

    <button class="btn btn-success w-100" name="update_movie">Save Changes</button>
    <button type="button" class="btn btn-secondary w-100 mt-2" onclick="editBox.style.display='none'">Cancel</button>
  </form>
</div>

<script>
  const editBox = document.getElementById("editBox");

  function editMovie(id, title, desc, poster) {
    editBox.style.display = "flex";
    document.getElementById("editId").value = id;
    document.getElementById("editTitle").value = title;
    document.getElementById("editDesc").value = desc;
    document.getElementById("editPoster").value = poster;
  }
</script>

</div>
</body>
</html>
