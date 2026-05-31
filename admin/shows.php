<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

// Fetch movies for dropdown
$movies = $pdo->query("SELECT * FROM movie_list ORDER BY title")->fetchAll(PDO::FETCH_ASSOC);

// Add Show
if (isset($_POST["add_show"])) {
    $movie_id = $_POST["movie_id"];
    $screen = $_POST["screen"];
    $show_time = $_POST["show_time"];
    $price = $_POST["price"];

    $pdo->prepare("INSERT INTO movie_shows (movie_id, screen_name, show_time, price) VALUES (?, ?, ?, ?)")
        ->execute([$movie_id, $screen, $show_time, $price]);

    header("Location: shows.php");
    exit;
}

// Update Show
if (isset($_POST["update_show"])) {
    $id = $_POST["id"];
    $movie_id = $_POST["movie_id"];
    $screen = $_POST["screen"];
    $show_time = $_POST["show_time"];
    $price = $_POST["price"];

    $pdo->prepare("UPDATE movie_shows SET movie_id=?, screen_name=?, show_time=?, price=? WHERE id=?")
        ->execute([$movie_id, $screen, $show_time, $price, $id]);

    header("Location: shows.php");
    exit;
}

// Delete show
if (isset($_GET["delete"])) {
    $pdo->prepare("DELETE FROM movie_shows WHERE id=?")->execute([$_GET["delete"]]);
    header("Location: shows.php");
    exit;
}

// Fetch all shows
$shows = $pdo->query("
    SELECT s.*, m.title 
    FROM movie_shows s
    JOIN movie_list m ON m.id = s.movie_id
    ORDER BY s.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Shows | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#0d0d0d; color:white;">

<?php include "sidebar.php"; ?>

<div style="margin-left:240px; padding:25px;">

<h2>🕒 Manage Shows</h2>
<hr>

<!-- Add Show Form -->
<form method="POST" class="mb-4">
  <h5>Add New Show</h5>
  <div class="row">
    <div class="col-md-3">
      <select name="movie_id" class="form-control" required>
        <option value="">Select Movie</option>
        <?php foreach ($movies as $m): ?>
        <option value="<?= $m["id"] ?>"><?= $m["title"] ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-md-2">
      <input type="text" name="screen" class="form-control" placeholder="Screen No." required>
    </div>

    <div class="col-md-3">
      <input type="datetime-local" name="show_time" class="form-control" required>
    </div>

    <div class="col-md-2">
      <input type="number" name="price" class="form-control" placeholder="Price" required>
    </div>

    <div class="col-md-2">
      <button class="btn btn-primary w-100" name="add_show">Add</button>
    </div>
  </div>
</form>

<!-- Table -->
<table class="table table-dark table-bordered table-hover align-middle">
  <tr class="text-center">
    <th>#</th>
    <th>Movie</th>
    <th>Screen</th>
    <th>Show Time</th>
    <th>Price</th>
    <th>Action</th>
  </tr>

  <?php foreach ($shows as $s): ?>
  <tr>
    <td class="text-center"><?= $s["id"] ?></td>
    <td><?= $s["title"] ?></td>
    <td><?= $s["screen_name"] ?></td>
    <td><?= $s["show_time"] ?></td>
    <td>₹ <?= $s["price"] ?></td>
    <td class="text-center">
      <button class="btn btn-warning btn-sm"
        onclick="editShow(<?= $s['id'] ?>, <?= $s['movie_id'] ?>, '<?= $s['screen_name'] ?>', '<?= $s['show_time'] ?>', <?= $s['price'] ?>)">
        Edit
      </button>
      <a href="shows.php?delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm"
        onclick="return confirm('Delete this show?')">Delete</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

<!-- EDIT POPUP -->
<div id="editBox" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
background:rgba(0,0,0,0.7); justify-content:center; align-items:center;">
  <form method="POST" style="background:#1c1c1c; padding:25px; width:440px; border-radius:10px;">
    <h4 class="text-center mb-3">Edit Show</h4>
    <input type="hidden" name="id" id="editId">

    <label>Movie</label>
    <select name="movie_id" id="editMovie" class="form-control mb-2">
      <?php foreach ($movies as $m): ?>
      <option value="<?= $m["id"] ?>"><?= $m["title"] ?></option>
      <?php endforeach; ?>
    </select>

    <label>Screen</label>
    <input type="text" class="form-control mb-2" name="screen" id="editScreen">

    <label>Show Time</label>
    <input type="datetime-local" class="form-control mb-2" name="show_time" id="editTime">

    <label>Price</label>
    <input type="number" class="form-control mb-2" name="price" id="editPrice">

    <button class="btn btn-success w-100" name="update_show">Save Changes</button>
    <button type="button" class="btn btn-secondary w-100 mt-2" onclick="editBox.style.display='none'">Cancel</button>
  </form>
</div>

<script>
  const editBox = document.getElementById("editBox");

  function editShow(id, movie, screen, time, price) {
    editBox.style.display = "flex";
    document.getElementById("editId").value = id;
    document.getElementById("editMovie").value = movie;
    document.getElementById("editScreen").value = screen;
    document.getElementById("editTime").value = time.replace(" ", "T");
    document.getElementById("editPrice").value = price;
  }
</script>

</div>
</body>
</html>
